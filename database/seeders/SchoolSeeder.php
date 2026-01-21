<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Classroom;
use App\Models\Subject;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;

class SchoolSeeder extends Seeder
{
    public function run()
    {
        // 1. Buat Akun Admin
        User::create([
            'name' => 'Admin TU',
            'email' => 'admin@sekolah.id',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        // 2. Buat Akun Guru (Wali Kelas)
        $guru = User::create([
            'name' => 'Budi Santoso, S.Pd',
            'email' => 'guru@sekolah.id',
            'password' => Hash::make('password'),
            'role' => 'guru'
        ]);

        // 3. Buat Kelas (Wali: Pak Budi)
        $kelas = Classroom::create([
            'name' => 'Kelas 1A',
            'teacher_id' => $guru->id
        ]);

        // 4. Buat Mata Pelajaran
        $mtk = Subject::create(['name' => 'Matematika']);
        Subject::create(['name' => 'Bahasa Indonesia']);

        // 5. Buat Siswa
        Student::create([
            'nisn' => '12345678',
            'name' => 'Ahmad Siswa',
            'classroom_id' => $kelas->id
        ]);
    }
}