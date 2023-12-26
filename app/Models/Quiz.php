<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'deadline',
        'answer', // Include other attributes as needed
    ];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
