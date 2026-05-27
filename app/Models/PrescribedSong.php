<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PrescribedSong extends Model
{
    protected $fillable = ['title', 'audio_path', 'image_path', 'lyrics', 'order_index'];

    // Tự động xóa file vật lý khi model bị xóa
    protected static function boot()
    {
        parent::boot();
        static::deleting(function ($song) {
            if ($song->audio_path) Storage::disk('public')->delete($song->audio_path);
            if ($song->image_path) Storage::disk('public')->delete($song->image_path);
        });
    }
}
