<?php

namespace App\Http\Controllers\Chiensi;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\LearningProgress;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HocphanController extends Controller
{
    /**
     * Trang Danh mục học tập (Chuyên đề)
     */
    public function categoryIndex(Request $request)
    {
        $categories = Category::whereNull('parent_id')
            ->with(['childrenRecursive.lessons', 'lessons']) // Nạp bài giảng cho cả cha và con
            ->orderBy('order_index')
            ->get();

        $query = Lesson::with(['category', 'quizzes', 'mediaAssets']);

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category_id')) {
            // Lấy bài giảng của chính category đó
            $query->where('category_id', $request->category_id);
            $currentCategory = Category::find($request->category_id);
        } else {
            $currentCategory = null;
        }

        $lessons = $query->orderBy('order_index')->get();

        return view('chiensi.categories.index', compact('categories', 'lessons', 'currentCategory'));
    }

    /**
     * Hiển thị chi tiết học tập của một bài giảng
     */
    public function show($id)
    {
        $user = Auth::user();

        // 1. Lấy bài giảng
        $lesson = Lesson::with(['mediaAssets', 'quizzes', 'category'])->findOrFail($id);

        // 2. Phân loại Media (Ưu tiên PDF cho Slide)
        $videos = $lesson->mediaAssets->filter(fn($a) => in_array(strtoupper($a->file_type), ['MP4', 'MOV', 'VIDEO']));

        // Lấy slide: Ưu tiên PDF, nếu là PPTX thì vẫn giữ để xử lý sau (hoặc bạn đã convert hết sang PDF)
        // $slides = $lesson->mediaAssets->filter(fn($a) => in_array(strtoupper($a->file_type), ['PDF', 'PPTX', 'PPT']));
        $slides = $lesson->mediaAssets->filter(function ($a) {
            return in_array(strtoupper($a->file_type), ['PDF']);
        })->map(function ($a) {
            // Sử dụng route trung gian thay vì link asset trực tiếp
            $a->stream_url = route('pdf.stream', ['id' => $a->id]);
            return $a;
        });
        $documents = $lesson->mediaAssets->filter(fn($a) => in_array(strtoupper($a->file_type), ['DOCX', 'DOC', 'ZIP', 'XLSX', 'PDF']));

        // 3. Tiến độ học tập
        $progress = LearningProgress::firstOrCreate(
            ['user_id' => $user->id, 'lesson_id' => $id],
            ['completed_parts' => []]
        );

        $navItems = [
            ['id' => 'noidung', 'label' => '1. Nội dung', 'icon' => 'fa-regular fa-file-lines'],
            ['id' => 'video', 'label' => '2. Video bài giảng', 'icon' => 'fa-regular fa-circle-play'],
            ['id' => 'tomtat', 'label' => '3. Tóm tắt', 'icon' => 'fa-solid fa-list-ul'],
        ];

        $focusPoints = array_filter(explode("\n", $lesson->summary));
        if (empty($focusPoints)) {
            $focusPoints = ['Nội dung đang được cập nhật...'];
        }

        return view('chiensi.Lessons.index', compact(
            'lesson',
            'videos',
            'slides',
            'documents',
            'progress',
            'navItems',
            'focusPoints'
        ));
    }

    /**
     * AJAX: Đánh dấu hoàn thành từng phần (Nội dung, Video, Slide...)
     */
    public function updateProgress(Request $request, $id)
    {
        $part = $request->input('part');
        $user = Auth::user();

        $progress = LearningProgress::where('user_id', $user->id)
            ->where('lesson_id', $id)
            ->first();

        if ($progress) {
            $progress->updateProgressPart($part);

            $parts = $progress->completed_parts ?? [];

            // CHỈ đánh dấu hoàn thành nếu có cả 'kiemtra' (đã đạt)
            $required = ['noidung', 'video', 'kiemtra'];
            $isAllDone = collect($required)->every(fn($item) => in_array($item, $parts));

            if ($isAllDone) {
                $progress->markCompleted();
            }

            return response()->json([
                'status' => 'success',
                'completed_parts' => $progress->completed_parts,
                'is_completed' => $progress->is_completed
            ]);
        }

        return response()->json(['status' => 'error'], 400);
    }
}
