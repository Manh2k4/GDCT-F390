<?php

namespace App\Http\Controllers\Chiensi;

use App\Http\Controllers\Controller;
use App\Models\PrescribedSong;
use App\Models\MilitaryDance;
use Illuminate\Http\Request;

class VanNgheController extends Controller
{
    /**
     * Danh sách 15 bài hát quy định
     */
    public function indexSongs(Request $request)
    {
        $query = PrescribedSong::query();

        // Tìm kiếm theo tên bài hát
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $songs = $query->orderBy('order_index', 'asc')->get();

        return view('chiensi.songs.index', compact('songs'));
    }

    /**
     * Chi tiết bài hát (Lời bài hát + Audio)
     */
    public function showSong($id)
    {
        $song = PrescribedSong::findOrFail($id);

        // Lấy danh sách 15 bài để làm menu nhanh bên cạnh (Sidebar)
        $allSongs = PrescribedSong::orderBy('order_index', 'asc')->get();

        return view('chiensi.songs.show', compact('song', 'allSongs'));
    }

    /**
     * Danh sách 5 điệu vũ quân đội
     */
    public function indexDances(Request $request)
    {
        $query = MilitaryDance::query();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $dances = $query->orderBy('order_index', 'asc')->get();

        return view('chiensi.dances.index', compact('dances'));
    }

    public function showDance($id)
    {
        $dance = MilitaryDance::findOrFail($id);
        $allDances = MilitaryDance::orderBy('order_index', 'asc')->get(); // Để làm menu chuyển bài nhanh
        return view('chiensi.dances.show', compact('dance', 'allDances'));
    }
}
