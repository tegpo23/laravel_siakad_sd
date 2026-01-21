<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Student;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. BUAT AKUN ADMIN
        User::create([
            'name' => 'Operator Sekolah',
            'email' => 'admin@sekolah.com',
            'password' => bcrypt('password'), 
            'role' => 'admin',
        ]);

        // 2. BUAT AKUN KEPALA SEKOLAH
        User::create([
            'name' => 'Bapak Kepala Sekolah',
            'email' => 'kepsek@sekolah.com',
            'password' => bcrypt('password'),
            'role' => 'kepsek',
            'nip' => '198001012000121001',
        ]);

        // 3. BUAT AKUN GURU (CONTOH 1)
        $guru = User::create([
            'name' => 'Budi Santoso, S.Pd',
            'email' => 'guru@sekolah.id',
            'password' => bcrypt('password'),
            'role' => 'guru',
            'nip' => '198505052010011005',
        ]);

        // 4. BUAT AKUN SISWA (CONTOH 1)
        $siswaUser = User::create([
            'name' => 'Ahmad Siswa',
            'email' => 'siswa@sekolah.com',
            'password' => bcrypt('123456'),
            'role' => 'siswa',
        ]);

        // Karena dia siswa, buat juga data di tabel students
        Student::create([
            'name' => $siswaUser->name,
            'nisn' => '0012345678',
            'gender' => 'Laki-laki',
            'classroom_id' => null, // Belum punya kelas
        ]);
    }
}