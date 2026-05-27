<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class MilitaryDance extends Model
{
    // slider_images thay thế cho notes
    protected $fillable = ['title', 'video_path', 'slider_images', 'order_index'];

    // Ép kiểu JSON trong DB thành mảng PHP tự động
    protected $casts = [
        'slider_images' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();

        // Xóa file vật lý khi xóa bản ghi
        static::deleting(function ($dance) {
            // Xóa video
            if ($dance->video_path) {
                Storage::disk('public')->delete($dance->video_path);
            }

            // Xóa toàn bộ ảnh trong slider
            if ($dance->slider_images && is_array($dance->slider_images)) {
                foreach ($dance->slider_images as $imagePath) {
                    Storage::disk('public')->delete($imagePath);
                }
            }
        });
    }
}
