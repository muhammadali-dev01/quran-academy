<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HifzLog extends Model
{
    protected $fillable = [
        'student_id', 'surah_number', 'surah_name',
        'status', 'ayat_from', 'ayat_to',
        'completed_at', 'last_revised_at', 'revision_count',
    ];

    protected $casts = [
        'completed_at' => 'datetime',
        'last_revised_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}