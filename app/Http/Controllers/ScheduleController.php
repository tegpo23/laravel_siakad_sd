<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Subject;
use App\Models\Classroom;
use App\Models\User;
use App\Models\Student; // Pastikan import Student
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    // ====================================================
    // 1. HALAMAN JADWAL (Admin, Guru, Kepsek)
    // ====================================================
    public function index()
    {
        $user = auth()->user();

        // --- FILTER UNTUK GURU (Hanya lihat jadwal kelas binaannya) ---
        if ($user->role == 'guru') {
            // 1. Cari kelas binaan guru ini
            $kelas = Classroom::where('teacher_id', $user->id)->first();

            // 2. Jika guru belum punya kelas
            if (!$kelas) {
                return redirect()->route('dashboard')->with('error', 'Anda belum diatur sebagai Wali Kelas.');
            }

            // 3. Ambil jadwal HANYA untuk kelas tersebut
            //    (Urutkan berdasarkan hari dan jam agar rapi)
            $schedules = Schedule::with(['classroom', 'subject', 'teacher'])
                        ->where('classroom_id', $kelas->id)
                        ->orderByRaw("FIELD(day, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
                        ->orderBy('start_time')
                        ->get();

        } else {
            // --- ADMIN & KEPSEK (Lihat Semua) ---
            $schedules = Schedule::with(['classroom', 'subject', 'teacher'])
                        ->orderByRaw("FIELD(day, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
                        ->orderBy('start_time')
                        ->get();
        }

        return view('schedules.index', compact('schedules'));
    }

    // ====================================================
    // 2. FORM TAMBAH & EDIT (Tetap Sama)
    // ====================================================
    public function create()
    {
        $classrooms = Classroom::all();
        $subjects = Subject::all();
        // Ambil user yang role-nya guru untuk dropdown
        $teachers = User::where('role', 'guru')->get(); 
        
        return view('schedules.create', compact('classrooms', 'subjects', 'teachers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'day' => 'required',
            'start_time' => 'required',
            'end_time' => 'required',
            'classroom_id' => 'required',
            'subject_id' => 'required',
            'teacher_id' => 'required',
        ]);

        Schedule::create($request->all());
        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil ditambahkan!');
    }

    public function edit(Schedule $schedule)
    {
        $classrooms = Classroom::all();
        $subjects = Subject::all();
        $teachers = User::where('role', 'guru')->get();

        return view('schedules.edit', compact('schedule', 'classrooms', 'subjects', 'teachers'));
    }

    public function update(Request $request, Schedule $schedule)
    {
        $request->validate([
            'day' => 'required',
            'classroom_id' => 'required',
            'subject_id' => 'required',
        ]); // Validasi bisa dilengkapi sesuai kebutuhan

        $schedule->update($request->all());
        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil diperbarui!');
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();
        return redirect()->route('schedules.index')->with('success', 'Jadwal berhasil dihapus!');
    }

    // ====================================================
    // 3. JADWAL KHUSUS SISWA (Menu: Jadwal Saya)
    // ====================================================
    public function mySchedule()
    {
        $user_name = auth()->user()->name;

        // 1. Cari data siswa berdasarkan nama user yang login
        $student = Student::where('name', $user_name)->first();

        // 2. Cek jika data siswa tidak ditemukan
        if (!$student) {
            return back()->with('error', 'Data siswa tidak ditemukan. Pastikan nama akun sesuai.');
        }

        // 3. Cek jika siswa belum masuk kelas
        if (!$student->classroom_id) {
            return back()->with('error', 'Anda belum dimasukkan ke dalam kelas.');
        }

        // 4. Ambil jadwal HANYA untuk kelas siswa tersebut
        $schedules = Schedule::with(['subject', 'teacher'])
                    ->where('classroom_id', $student->classroom_id)
                    ->orderByRaw("FIELD(day, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
                    ->orderBy('start_time')
                    ->get();
        return view('schedules.my_schedule', compact('schedules', 'student'));
    }
}