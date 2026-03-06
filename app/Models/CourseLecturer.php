<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseLecturer extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'user_id',
    ];

    // Relasi ke course
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // Relasi ke user (dosen)
    public function lecturer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}