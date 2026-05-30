<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassModel extends Model
{
    protected $table = 'classes';

    protected $fillable = [
        'enrollment_id',
        'scheduled_at',
        'ended_at',
        'platform',
        'meeting_link',
        'meeting_id',
        'recording_url',
        'status',
        'teacher_notes',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'class_id');
    }
}