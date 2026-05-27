<?php

namespace App\Http\Controllers\Chiensi;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\LearningProgress;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LessonController extends Controller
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

        // 1. Lấy bài giảng kèm theo toàn bộ tài nguyên và bài kiểm tra
        $lesson = Lesson::with(['mediaAssets', 'quizzes', 'category'])->findOrFail($id);

        // 1. Lấy hoặc Tạo tiến độ
        $progress = LearningProgress::firstOrCreate(
            ['user_id' => $user->id, 'lesson_id' => $id],
            ['completed_parts' => ['noidung']] // Mặc định đã xem nội dung khi vào trang
        );

        // 2. Cập nhật thời gian xem lần cuối (để hiện bên Cán bộ)
        $progress->update(['last_viewed_at' => now()]);

        // 2. Phân loại Media theo Tab (Dựa vào file_type trong DB)
        // Tab Video
        $videos = $lesson->mediaAssets->filter(function ($asset) {
            return in_array(strtoupper($asset->file_type), ['MP4', 'MOV', 'AVI', 'VIDEO']);
        });

        // Tab Slide
        $slides = $lesson->mediaAssets->filter(function ($asset) {
            return in_array(strtoupper($asset->file_type), ['PPTX', 'PPT', 'PDF']);
        });

        // Tài liệu liên quan (Hiển thị ở Sidebar_documents)
        $documents = $lesson->mediaAssets->filter(function ($asset) {
            return in_array(strtoupper($asset->file_type), ['DOCX', 'DOC', 'XLSX', 'PDF', 'ZIP']);
        });


        return view('chiensi.Lessons.index', compact(
            'lesson',
            'videos',
            'slides',
            'documents',
            'progress',
            'focusPoints'
        ));
    }

    /**
     * AJAX: Đánh dấu hoàn thành từng phần (Nội dung, Video, Slide...)
     */
    public function updateProgress(Request $request, $id)
    {
        $part = $request->input('part'); // noidung, video, slide, tomtat
        $user = Auth::user();

        $progress = LearningProgress::where('user_id', $user->id)
            ->where('lesson_id', $id)
            ->first();

        if ($progress) {
            $progress->updateProgressPart($part);

            // Logic: Nếu đã học xong nội dung và xem video thì coi như hoàn thành bài học
            $parts = $progress->completed_parts;
            if (in_array('noidung', $parts) && in_array('video', $parts)) {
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
