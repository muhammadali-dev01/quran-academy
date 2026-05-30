<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Homework extends Model
{
    protected $fillable = [
        'class_id', 'title', 'description', 'due_at', 'max_score',
    ];

    protected $casts = [
        'due_at' => 'datetime',
    ];

    public function classModel()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    public function submissions()
    {
        return $this->hasMany(HomeworkSubmission::class);
    }
}