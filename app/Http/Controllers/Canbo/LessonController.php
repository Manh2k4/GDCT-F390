<?php

namespace App\Http\Controllers\Canbo;


use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Lesson;
use App\Models\MediaAsset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log; // Quan trọng
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class LessonController extends Controller
{
    /**
     * Hiển thị danh sách bài giảng kèm bộ lọc
     */
    public function index(Request $request)
    {
        $query = Lesson::with(['category', 'mediaAssets'])->latest();

        if ($request->has('search')) {
            $query->search($request->search);
        }

        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $lessons = $query->paginate(15);
        $categories = Category::whereNull('parent_id')->get();

        return view('canbo.lessons.index', compact('lessons', 'categories'));
    }


    public function create()
    {
        // Lấy tất cả danh mục và dựng cây để hiển thị phân cấp trong select
        $allCategories = Category::orderBy('order_index')->get();
        $categories = $this->buildTree($allCategories);

        return view('canbo.lessons.create', compact('categories'));
    }

    public function edit($id)
    {
        $lesson = Lesson::with('mediaAssets')->findOrFail($id);
        $allCategories = Category::orderBy('order_index')->get();
        $categories = $this->buildTree($allCategories);

        return view('canbo.lessons.create', compact('lesson', 'categories'));
    }

    /**
     * LOGIC TRỌNG TÂM: Lưu toàn bộ thông tin bài giảng
     * Xử lý: Upsert Category, Upload Media, Sync Pivot
     */
    public function saveAll(Request $request)
    {
        // 1. Validation
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'summary' => 'nullable',
            'content_text' => 'required',
            'files.*' => 'nullable|file|mimes:pdf,doc,docx,mp4,pptx|max:204800',
        ], [
            'category_id.required' => 'Vui lòng chọn danh mục bài giảng.',
            'content_text.required' => 'Nội dung bài giảng không được để trống.',
            'files.*.max' => 'File tải lên không được vượt quá 200MB',
        ]);

        DB::beginTransaction();
        try {
            $lesson = Lesson::updateOrCreate(
                ['id' => $request->input('lesson_id')],
                [
                    'category_id' => $request->input('category_id'),
                    'title'        => $request->input('title'),
                    'summary'      => $request->input('summary'),
                    'content_text' => $request->input('content_text'),
                    'order_index'  => $request->input('order_index', 0),
                    'created_by'   => Auth::id() ?? 1
                ]
            );

            if ($request->hasFile('files')) {
                Log::info('Số lượng file nhận được: ' . count($request->file('files')));
                foreach ($request->file('files') as $file) {
                    if (!$file->isValid()) {
                        Log::error('File lỗi: ' . $file->getErrorMessage());
                        throw new \Exception("Lỗi file: " . $file->getClientOriginalName());
                    }

                    $fileName = time() . '_' . $file->getClientOriginalName();
                    // Sửa lại cách lưu để chắc chắn
                    $path = $file->storeAs('lessons/media', $fileName, 'public');

                    Log::info('Đã lưu file vào: ' . $path);

                    $media = MediaAsset::create([
                        'file_name' => $file->getClientOriginalName(),
                        'file_type' => strtoupper($file->getClientOriginalExtension()),
                        'file_url'  => 'storage/' . $path, // Lưu trực tiếp path để dễ quản lý
                        'file_size' => $file->getSize(),
                        'duration'  => 0,
                    ]);



                    $currentCount = DB::table('lesson_media')->where('lesson_id', $lesson->id)->count();
                    $lesson->mediaAssets()->attach($media->id, ['priority' => $currentCount + 1]);
                }
            } else {
                Log::warning('Không tìm thấy file trong request');
            }
            if ($request->has('has_files') && !$request->hasFile('files')) {
                return response()->json(['success' => false, 'message' => 'File quá lớn hoặc không thể tải lên. Vui lòng kiểm tra cấu hình server.'], 422);
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Lưu bài giảng và tài liệu thành công!', 'redirect' => route('canbo.lessons.index')]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()], 500);
        }
    }

    public function uploadImage(Request $request)
    {
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            // Lưu vào thư mục public/uploads/images
            $path = $file->store('uploads/images', 'public');

            return response()->json([
                'location' => asset('storage/' . $path) // Trả về URL cho TinyMCE nhúng vào nội dung
            ]);
        }
        return response()->json(['error' => 'No file uploaded'], 400);
    }

    /**
     * Xóa bài giảng và dọn dẹp tài nguyên
     */
    public function destroy($id)
    {
        $lesson = Lesson::findOrFail($id);

        DB::beginTransaction();
        try {
            // 1. Gỡ bỏ liên kết với Media Assets (pivot table)
            // Lưu ý: detach() chỉ xóa dòng trong bảng trung gian, không xóa file vật lý
            if ($lesson->mediaAssets()) {
                $lesson->mediaAssets()->detach();
            }

            // 2. Xóa bài giảng
            $lesson->delete();

            DB::commit();
            return redirect()->route('canbo.lessons.index')->with('success', 'Đã xóa bài giảng thành công.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Lỗi xóa bài giảng ID $id: " . $e->getMessage());
            return back()->with('error', 'Có lỗi xảy ra trong quá trình xóa.');
        }
    }



    public function categoryIndex()
    {
        $categories = Category::with(['lessons', 'childrenRecursive.lessons']) // Tải cả bài giảng của con
            ->whereNull('parent_id')
            ->orderBy('order_index')
            ->get();

        return view('canbo.categories.index', compact('categories'));
    }

    public function categoryCreate()
    {
        $allCategories = Category::orderBy('order_index')->get();
        $parentCategories = $this->buildTree($allCategories);
        return view('canbo.categories.create_edit', compact('parentCategories'));
    }


    // HÀM QUAN TRỌNG NHẤT BỊ THIẾU
    public function categoryStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
            'order_index' => 'nullable|integer',
        ]);

        try {
            Category::create($request->all());
            return redirect()->route('canbo.categories.index')->with('success', 'Thêm mới thành công!');
        } catch (\Exception $e) {
            return back()->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }

    public function categoryEdit(Category $category)
    {
        $allCategories = Category::where('id', '!=', $category->id)->orderBy('order_index')->get();
        $parentCategories = $this->buildTree($allCategories);
        return view('canbo.categories.create_edit', compact('category', 'parentCategories'));
    }

    // HÀM CẬP NHẬT CŨNG BỊ THIẾU
    public function categoryUpdate(Request $request, Category $category)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
        ]);

        try {
            if ($request->parent_id == $category->id) {
                return back()->with('error', 'Không thể chọn chính mình làm cha!');
            }
            $category->update($request->all());
            return redirect()->route('canbo.categories.index')->with('success', 'Cập nhật thành công!');
        } catch (\Exception $e) {
            return back()->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }

    public function categoryDestroy(Category $category)
    {
        if ($category->children()->exists()) {
            return back()->with('error', 'Không thể xóa vì có danh mục con!');
        }
        if ($category->lessons()->exists()) {
            return back()->with('error', 'Không thể xóa vì có bài học bên trong!');
        }
        $category->delete();
        return redirect()->route('canbo.categories.index')->with('success', 'Xóa thành công!');
    }

    private function buildTree($categories, $parentId = null, $char = '', &$result = [])
    {
        foreach ($categories as $key => $item) {
            if ($item->parent_id == $parentId) {
                // Sử dụng ký tự └─ để phân cấp
                $prefix = ($char == '') ? '' : $char . '└─ ';

                $item->title_show = $prefix . $item->title;
                $result[] = $item;
                unset($categories[$key]);

                // QUAN TRỌNG: Dùng khoảng trắng thực tế (space), không dùng &nbsp;
                // Mỗi cấp con sẽ thêm thanh dọc │ và 3 khoảng trắng
                $this->buildTree($categories, $item->id, $char . '│   ', $result);
            }
        }
        return $result;
    }
}
