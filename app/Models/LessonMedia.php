<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class LessonMedia extends Pivot
{
    // Chỉ định tên bảng vì Laravel mặc định sẽ tìm bảng lesson_media (alphabetical order)
    protected $table = 'lesson_media';

    // Cho phép gán hàng loạt các cột này
    protected $fillable = [
        'lesson_id',
        'media_asset_id',
        'priority'
    ];

    // Tắt timestamps nếu trong migration bạn không khai báo $table->timestamps()
    public $timestamps = false;

    /**
     * Quan hệ ngược lại với Bài học
     */
    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    /**
     * Quan hệ ngược lại với Tài nguyên đa phương tiện
     */
    public function mediaAsset()
    {
        return $this->belongsTo(MediaAsset::class);
    }

    /**
     * Scope: Sắp xếp theo thứ tự ưu tiên hiển thị
     */
    public function scopeSorted($query)
    {
        return $query->orderBy('priority', 'asc');
    }
    public function mediaAssets()
    {
        return $this->belongsToMany(MediaAsset::class, 'lesson_media')
            ->withPivot('priority')
            ->withTimestamps();
    }
}
