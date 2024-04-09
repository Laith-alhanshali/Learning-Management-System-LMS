<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'subject_id', 'quiz_deadline', 'quiz_time'];

    protected $dates = [
        'quiz_deadline',
    ];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function questions() {
        return $this->hasMany(Question::class);
    }
}
