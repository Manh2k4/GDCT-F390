<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $fillable = ['category_id', 'title', 'summary', 'content_text', 'order_index', 'created_by'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Quan hệ N-N với Media qua bảng trung gian lesson_media
    public function mediaAssets()
    {
        return $this->belongsToMany(MediaAsset::class, 'lesson_media')
            ->withPivot('priority')
            ->orderByPivot('priority');
    }

    public function quizzes() // Thêm chữ 's' để thành số nhiều
    {
        return $this->hasMany(Quiz::class); // Đổi hasOne thành hasMany
    }

    public function scopeSearch($query, $title)
    {
        return $query->where('title', 'LIKE', "%$title%");
    }
    public function learningProgress()
    {
        // Một bài học có nhiều bản ghi tiến độ (mỗi bản ghi cho 1 chiến sĩ)
        return $this->hasMany(LearningProgress::class, 'lesson_id');
    }
}
