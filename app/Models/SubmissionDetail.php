<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubmissionDetail extends Model
{
    protected $fillable = ['submission_id', 'question_id', 'selected_option_id', 'is_right'];

    protected $casts = ['is_right' => 'boolean'];

    public function submission()
    {
        return $this->belongsTo(QuizSubmission::class);
    }
    public function question()
    {
        return $this->belongsTo(Question::class);
    }
    public function selectedOption()
    {
        return $this->belongsTo(QuestionOption::class, 'selected_option_id');
    }
}
