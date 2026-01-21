<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;
    protected $guarded = [];
// Accessor Nilai Akhir
public function getNilaiAkhirAttribute() {
    return ($this->tugas * 0.3) + ($this->uts * 0.3) + ($this->uas * 0.4);
}
public function student() { return $this->belongsTo(Student::class); }
public function subject() { return $this->belongsTo(Subject::class); }

}
