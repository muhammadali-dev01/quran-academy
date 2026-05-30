<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    protected $fillable = [
        'course_id', 'title', 'type', 'total_marks',
        'passing_marks', 'questions', 'scheduled_at',
        'duration_minutes', 'status',
    ];

    protected $casts = [
        'questions' => 'array',
        'scheduled_at' => 'datetime',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function results()
    {
        return $this->hasMany(Result::class);
    }
}