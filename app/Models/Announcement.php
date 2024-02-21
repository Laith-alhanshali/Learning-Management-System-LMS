<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;
    public $fillable = ['title', 'content'];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
