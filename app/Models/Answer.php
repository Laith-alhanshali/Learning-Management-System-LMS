<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;

class Answer extends Model
{
    use HasFactory;

    protected $fillable = ['quiz_id', 'user_id', 'submitter_name', 'submission_date', 'students_answers', 'grade', 'quiz_name'];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
