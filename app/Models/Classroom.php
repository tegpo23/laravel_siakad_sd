<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classroom extends Model
{
    use HasFactory;
    
    protected $guarded = [];

    // TAMBAHKAN KODE INI:
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
}