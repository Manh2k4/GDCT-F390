<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'title',
        'parent_id',
        'order_index',
        'description'
    ];

    public function lessons()
    {
        return $this->hasMany(Lesson::class)->orderBy('order_index');
    }

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Lấy các con trực tiếp
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('order_index');
    }

    // Lấy tất cả các cấp con (Đệ quy)
    public function childrenRecursive()
    {
        return $this->children()->with('childrenRecursive');
    }
    public function getTotalLessonsCount()
    {
        // Đếm số bài giảng trực tiếp của danh mục hiện tại
        $count = $this->lessons->count();

        // Duyệt qua các danh mục con và cộng dồn số bài của chúng (đệ quy)
        foreach ($this->childrenRecursive as $child) {
            $count += $child->getTotalLessonsCount();
        }

        return $count;
    }

    public function getTotalQuizzesCount()
    {
        // 1. Đếm số bộ đề (quiz) nằm trong các bài giảng trực tiếp của danh mục này
        // Cần đảm bảo quan hệ lessons.quizzes đã được load
        $count = $this->lessons->sum(function ($lesson) {
            return $lesson->quizzes ? $lesson->quizzes->count() : 0;
        });

        // 2. Đệ quy cộng dồn số lượng từ các danh mục con
        foreach ($this->childrenRecursive as $child) {
            $count += $child->getTotalQuizzesCount();
        }

        return $count;
    }
}
