<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'subject_id', 'quiz_deadline', 'quiz_time', 'quiz_start_time', 'is_locked', 'type'];

    protected $casts = [
        'quiz_deadline' => 'datetime',
        'quiz_start_time' => 'datetime',
        'is_locked' => 'boolean',
    ];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }

    public function isSubmittedBy($userId)
    {
        return $this->answers()->where('user_id', $userId)->exists();
    }
}
