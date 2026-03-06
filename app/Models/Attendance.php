<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'date',
        'waktu_absen',
        'status',
        'keterangan',
        'pesan_guru',
        'latitude',
        'longitude',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke mata kuliah
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}