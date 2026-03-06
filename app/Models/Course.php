<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_matkul',
        'nama_matkul',
        'sks',
        'deskripsi',
    ];

    // Relasi ke dosen (many-to-many)
    public function lecturers()
    {
        return $this->belongsToMany(User::class, 'course_lecturers', 'course_id', 'user_id');
    }

    // Relasi ke absensi
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}