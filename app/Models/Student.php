<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',      // Jika nanti pakai relasi ID
        'classroom_id',
        'nisn',
        'name',
        'gender',       // <--- WAJIB ADA
        'address',      // <--- WAJIB ADA
        'photo'         // Jika ada foto di tabel siswa
    ];

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }
}