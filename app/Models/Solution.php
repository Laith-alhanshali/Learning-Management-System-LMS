<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Solution extends Model
{
    use HasFactory;

    public $fillable = ['task_id', 'description', 'submission_date', 'submitter_name', 'submitter_email', 'evaluation_points', 'evaluation_time','file_path'];

    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'submitter_email', 'email');
    }
}
