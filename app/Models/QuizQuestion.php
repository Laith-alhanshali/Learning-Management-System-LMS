<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizQuestion extends Model
{
    use HasFactory;
    protected $fillable = [
        'question_text',
        'question_type',
        // Add more fillable fields for each question type
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }
}
