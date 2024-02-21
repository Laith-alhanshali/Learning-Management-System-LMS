<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;
    public $fillable = [
        'name',
        'description',
        'subject_code',
        'credit_value',
        'image_url',
    ];

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }

    //public function user()
    //{
    //    return $this->belongsTo(User::class);
    //}
    public function teacher()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function students()
    {
        return $this->belongsToMany(User::class)->where('is_teacher', false);
    }

    public function announcements()
    {
        return $this->hasMany(Announcement::class);
    }

    public function files()
    {
        return $this->hasMany(File::class);
    }
}
