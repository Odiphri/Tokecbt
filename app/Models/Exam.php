<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    protected $fillable = [
        'title', 'subject_id', 'class_id', 'created_by',
        'duration_minutes', 'shuffle', 'start_at', 'end_at',
        'result_enabled', 'status'
    ];

    protected $casts = [
        'shuffle' => 'boolean',
        'result_enabled' => 'boolean',
        'start_at' => 'datetime',
        'end_at' => 'datetime',
    ];

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function class()
    {
        return $this->belongsTo(ClassRoom::class, 'class_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function questions()
    {
        return $this->hasMany(Question::class, 'exam_id');
    }

    public function attempts()
    {
        return $this->hasMany(Attempt::class, 'exam_id');
    }
}
