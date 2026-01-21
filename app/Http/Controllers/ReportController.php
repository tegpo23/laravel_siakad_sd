<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Grade;
use App\Models\Attendance;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; 

class ReportController extends Controller
{
    // --- FUNGSI 1: Tampilkan Halaman Pilih Siswa (SUDAH DIFILTER) ---
    public function index() 
    {
        $user = auth()->user();

        // LOGIKA FILTER: Cek apakah user adalah Guru
        if ($user->role == 'guru') {
            // 1. Cari kelas yang diajar guru ini
            $kelas = Classroom::where('teacher_id', $user->id)->first();

            // 2. Jika guru belum punya kelas
            if (!$kelas) {
                return redirect()->back()->with('error', 'Anda belum diatur sebagai Wali Kelas. Hubungi Admin.');
            }

            // 3. Ambil siswa HANYA dari kelas tersebut
            $students = Student::with('classroom')
                        ->where('classroom_id', $kelas->id)
                        ->get();
        } else {
            // Jika Admin/Kepsek, ambil SEMUA data siswa
            $students = Student::with('classroom')->get();
        }

        return view('reports.index', compact('students'));
    }

    // --- FUNGSI 2: Download PDF (DENGAN KEAMANAN) ---
    public function downloadPDF($student_id, $semester)
    {
        $student = Student::findOrFail($student_id);

        // KEAMANAN TAMBAHAN: Cegah guru download rapor kelas lain
        if (auth()->user()->role == 'guru') {
            $kelasGuru = Classroom::where('teacher_id', auth()->user()->id)->first();
            
            // Jika ID kelas siswa BEDA dengan ID kelas guru
            if (!$kelasGuru || $student->classroom_id != $kelasGuru->id) {
                return redirect()->back()->with('error', 'Anda tidak berhak mencetak rapor siswa ini!');
            }
        }

        // Ambil Nilai
        $grades = Grade::with('subject')
                    ->where('student_id', $student_id)
                    ->where('semester', $semester)->get();

        // AMBIL KEHADIRAN
        $attendance = Attendance::where('student_id', $student_id)
                        ->where('semester', $semester)->first();

        // Generate PDF
        $pdf = Pdf::loadView('reports.rapor_pdf', compact('student', 'grades', 'semester', 'attendance'));
        
        // Nama file saat didownload
        return $pdf->download('Rapor_' . $student->name . '_' . $semester . '.pdf');
    }
}