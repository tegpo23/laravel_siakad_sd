<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Grade;
use App\Models\Classroom; 

class GradeController extends Controller
{
    // ==========================================
    // 1. HALAMAN DAFTAR SISWA
    // ==========================================
    public function index()
    {
        $user = auth()->user();

        // Cek Role User
        if ($user->role == 'guru') {
            // A. Cari kelas dimana guru ini menjadi wali kelas
            $kelas = Classroom::where('teacher_id', $user->id)->first();

            // B. Jika guru belum di-plotting ke kelas manapun
            if (!$kelas) {
                return redirect()->route('dashboard')->with('error', 'Anda belum terdaftar sebagai Wali Kelas. Hubungi Admin.');
            }

            // C. Ambil siswa HANYA yang ada di kelas tersebut
            $students = Student::with('classroom')
                        ->where('classroom_id', $kelas->id)
                        ->get();
        } else {
            // Jika Admin / Kepsek, tampilkan SEMUA siswa
            $students = Student::with('classroom')->get();
        }

        return view('grades.index', compact('students'));
    }

    // ==========================================
    // 2. HALAMAN INPUT NILAI
    // ==========================================
    public function create($student_id)
    {
        // Tips: Tambahkan validasi keamanan di sini juga
        $student = Student::findOrFail($student_id);
        
        // Cek Keamanan: Jika Guru mencoba akses siswa kelas lain lewat URL manual
        if (auth()->user()->role == 'guru') {
            $kelasGuru = Classroom::where('teacher_id', auth()->user()->id)->first();
            if ($student->classroom_id != $kelasGuru->id) {
                return redirect()->back()->with('error', 'Anda tidak berhak menginput nilai siswa kelas lain!');
            }
        }

        $subjects = Subject::all();
        return view('grades.create', compact('student', 'subjects'));
    }

    // ==========================================
    // 3. PROSES SIMPAN NILAI
    // ==========================================
    public function store(Request $request, $student_id)
    {
        Grade::updateOrCreate(
            [
                'student_id' => $student_id,
                'subject_id' => $request->subject_id,
                'semester' => 'ganjil' // Hardcode sementara
            ],
            [
                'tugas' => $request->tugas,
                'uts' => $request->uts,
                'uas' => $request->uas
            ]
        );

        return redirect('/grades')->with('success', 'Nilai berhasil disimpan!');
    }

    // ==========================================
    // 4. SISWA MELIHAT NILAI SENDIRI
    // ==========================================
    public function myGrades()
    {
        $user_name = auth()->user()->name;
        $student = Student::where('name', $user_name)->first();

        if (!$student) {
            return back()->with('error', 'Data siswa tidak ditemukan. Pastikan nama akun sama dengan nama data siswa.');
        }

        $grades = Grade::with('subject')
                    ->where('student_id', $student->id)
                    ->get();

        return view('grades.show_student', compact('student', 'grades'));
    }
}