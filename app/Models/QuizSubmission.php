<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizSubmission extends Model
{
    protected $table = 'quiz_submissions';

    protected $fillable = [
        'quiz_id',
        'user_id',
        'score',
        'total_questions',
        'correct_answers',
        'time_spent',
        'is_passed',
        'started_at',
        'completed_at',
        'attempt_count'
    ];

    protected $casts = [
        'is_passed' => 'boolean',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(SubmissionDetail::class, 'submission_id');
    }
    

    // Helper: Tính thời gian làm bài (phút)
    public function getDurationInMinutesAttribute()
    {
        return $this->started_at->diffInMinutes($this->completed_at);
    }
}
