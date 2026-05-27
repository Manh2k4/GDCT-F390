<?php

namespace App\Http\Controllers\Canbo;

use App\Http\Controllers\Controller;
use App\Models\PrescribedSong;
use App\Models\MilitaryDance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log; // Thêm dòng này


class MilitaryCultureController extends Controller
{
    public function indexSong(Request $request)
    {
        // Lấy danh sách bài hát và điệu vũ
        $songs = PrescribedSong::orderBy('order_index', 'asc')->get();
        $dances = MilitaryDance::orderBy('order_index', 'asc')->get();

        // Thống kê thông minh
        $stats = [
            'songs_count' => $songs->count(),
            'songs_has_audio' => $songs->whereNotNull('audio_path')->count(),
            'dances_count' => $dances->count(),
            'dances_has_video' => $dances->whereNotNull('video_path')->count(),
        ];

        return view('canbo.culture.songs.index', compact('songs', 'dances', 'stats'));
    }

    public function createSong()
    {
        return view('canbo.culture.songs.create_edit');
    }

    public function editSong($id)
    {
        $song = PrescribedSong::findOrFail($id);
        return view('canbo.culture.songs.create_edit', compact('song'));
    }

    // --- XỬ LÝ BÀI HÁT (SONGS) ---
    public function storeSong(Request $request)
    {
        // 1. Kiểm tra validation
        $request->validate([
            'title' => 'required|max:255',
            'audio' => 'nullable|mimes:mp3,wav|max:30720', // Tăng lên 30MB
            'image' => 'nullable|image|max:10240', // Tăng lên 10MB
            'order_index' => 'nullable|integer'
        ]);

        DB::beginTransaction();
        try {
            $data = $request->only(['title', 'lyrics', 'order_index']);

            if ($request->hasFile('audio')) {
                $data['audio_path'] = $request->file('audio')->store('culture/songs/audio', 'public');
            }
            if ($request->hasFile('image')) {
                $data['image_path'] = $request->file('image')->store('culture/songs/images', 'public');
            }

            PrescribedSong::create($data);

            DB::commit();
            return back()->with('success', 'Đã thêm bài hát mới thành công');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Lỗi thêm bài hát: " . $e->getMessage()); // Ghi log chi tiết
            return back()->withInput()->with('error', 'Lỗi hệ thống: ' . $e->getMessage());
        }
    }

    public function updateSong(Request $request, $id)
    {
        $song = PrescribedSong::findOrFail($id);

        $request->validate([
            'title' => 'required|max:255',
            'audio' => 'nullable|mimes:mp3,wav|max:30720',
            'image' => 'nullable|image|max:10240',
        ]);

        DB::beginTransaction();
        try {
            $data = $request->only(['title', 'lyrics', 'order_index']);

            if ($request->hasFile('audio')) {
                if ($song->audio_path) Storage::disk('public')->delete($song->audio_path);
                $data['audio_path'] = $request->file('audio')->store('culture/songs/audio', 'public');
            }
            if ($request->hasFile('image')) {
                if ($song->image_path) Storage::disk('public')->delete($song->image_path);
                $data['image_path'] = $request->file('image')->store('culture/songs/images', 'public');
            }

            $song->update($data);

            DB::commit();
            return back()->with('success', 'Cập nhật bài hát thành công');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Lỗi cập nhật bài hát ID $id: " . $e->getMessage());
            return back()->withInput()->with('error', 'Lỗi cập nhật: ' . $e->getMessage());
        }
    }

    public function indexDance(Request $request)
    {
        // Lấy danh sách bài hát và điệu vũ
        $songs = PrescribedSong::orderBy('order_index', 'asc')->get();
        $dances = MilitaryDance::orderBy('order_index', 'asc')->get();

        // Thống kê thông minh
        $stats = [
            'songs_count' => $songs->count(),
            'songs_has_audio' => $songs->whereNotNull('audio_path')->count(),
            'dances_count' => $dances->count(),
            'dances_has_video' => $dances->whereNotNull('video_path')->count(),
        ];

        return view('canbo.culture.dances.index', compact('songs', 'dances', 'stats'));
    }

    public function createDance()
    {
        return view('canbo.culture.dances.create_edit');
    }

    public function editDance($id)
    {
        $dance = MilitaryDance::findOrFail($id);
        return view('canbo.culture.dances.create_edit', compact('dance'));
    }

    public function storeDance(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'video' => 'nullable|mimes:mp4,mov,avi|max:153600',
            'slider_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120', // Validate từng ảnh
        ]);

        DB::beginTransaction();
        try {
            $data = $request->only(['title', 'order_index']);

            // 1. Xử lý Video
            if ($request->hasFile('video')) {
                $data['video_path'] = $request->file('video')->store('culture/dances/videos', 'public');
            }

            // 2. Xử lý Slide ảnh (Mảng ảnh)
            if ($request->hasFile('slider_images')) {
                $imagePaths = [];
                foreach ($request->file('slider_images') as $image) {
                    $imagePaths[] = $image->store('culture/dances/slides', 'public');
                }
                $data['slider_images'] = $imagePaths; // Model tự cast sang JSON
            }

            MilitaryDance::create($data);

            DB::commit();
            return back()->with('success', 'Đã thêm điệu vũ và slide hướng dẫn thành công');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Lỗi thêm điệu vũ: " . $e->getMessage());
            return back()->withInput()->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }

    public function updateDance(Request $request, $id)
    {
        $dance = MilitaryDance::findOrFail($id);

        $request->validate([
            'title' => 'required|max:255',
            'slider_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        DB::beginTransaction();
        try {
            $data = $request->only(['title', 'order_index']);

            // 1. Cập nhật Video
            if ($request->hasFile('video')) {
                if ($dance->video_path) Storage::disk('public')->delete($dance->video_path);
                $data['video_path'] = $request->file('video')->store('culture/dances/videos', 'public');
            }

            // 2. Cập nhật Slide ảnh (Ghi đè slide cũ)
            if ($request->hasFile('slider_images')) {
                // Xóa ảnh cũ trên đĩa
                if ($dance->slider_images) {
                    foreach ($dance->slider_images as $oldPath) {
                        Storage::disk('public')->delete($oldPath);
                    }
                }

                $imagePaths = [];
                foreach ($request->file('slider_images') as $image) {
                    $imagePaths[] = $image->store('culture/dances/slides', 'public');
                }
                $data['slider_images'] = $imagePaths;
            }

            $dance->update($data);

            DB::commit();
            return back()->with('success', 'Cập nhật điệu vũ thành công');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Lỗi cập nhật điệu vũ ID $id: " . $e->getMessage());
            return back()->withInput()->with('error', 'Lỗi hệ thống: ' . $e->getMessage());
        }
    }

    // --- XÓA BÀI HÁT ---
    public function destroySong($id)
    {
        try {
            $song = \App\Models\PrescribedSong::findOrFail($id);
            // Tự động xóa file vật lý thông qua logic Boot trong Model (nếu bạn đã thêm)
            // Hoặc xóa thủ công ở đây:
            if ($song->audio_path) Storage::disk('public')->delete($song->audio_path);
            if ($song->image_path) Storage::disk('public')->delete($song->image_path);

            $song->delete();
            return back()->with('success', 'Đã xóa bài hát thành công');
        } catch (\Exception $e) {
            return back()->with('error', 'Lỗi xóa bài hát: ' . $e->getMessage());
        }
    }

    // --- XÓA ĐIỆU VŨ ---
    public function destroyDance($id)
    {
        try {
            $dance = \App\Models\MilitaryDance::findOrFail($id);
            if ($dance->video_path) Storage::disk('public')->delete($dance->video_path);

            $dance->delete();
            return back()->with('success', 'Đã xóa điệu vũ thành công');
        } catch (\Exception $e) {
            return back()->with('error', 'Lỗi xóa điệu vũ: ' . $e->getMessage());
        }
    }
}
