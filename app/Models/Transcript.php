<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transcript extends Model
{
    protected $fillable = [
        'class_id',
        'text_content',
        'flagged',
        'flag_severity',
        'reviewed',
    ];

    public function classModel()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    public function flags()
    {
        return $this->hasMany(Flag::class);
    }
}