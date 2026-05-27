<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LearningProgress extends Model
{
    protected $table = 'learning_progress';

    protected $fillable = [
        'user_id',
        'lesson_id',
        'is_completed',
        'completed_parts',
        'last_viewed_at'
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'completed_parts' => 'array',
        'last_viewed_at' => 'datetime',
    ];

    // ================= RELATIONS =================
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    // ================= SCOPES =================
    public function scopeCompleted($query)
    {
        return $query->where('is_completed', true);
    }

    public function scopeInProgress($query)
    {
        return $query->where('is_completed', false)
            ->whereNotNull('completed_parts');
    }

    // ================= HELPER =================

    public function updateProgressPart($part)
    {
        $parts = $this->completed_parts ?? [];
        if (!in_array($part, $parts)) {
            $parts[] = $part;
            $this->completed_parts = $parts;
            $this->save();
        }
    }

    public function markCompleted()
    {
        $this->is_completed = true;
        $this->completed_at = now();
        $this->save();
    }
}
