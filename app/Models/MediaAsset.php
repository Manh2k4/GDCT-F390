<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MediaAsset extends Model
{
    protected $fillable = ['file_name', 'file_type', 'file_url', 'file_size', 'duration'];

    public function lessons()
    {
        return $this->belongsToMany(Lesson::class, 'lesson_media');
    }
    
}
        