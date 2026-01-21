<?php
namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    // 1. Tampilkan Form Input
    public function create($student_id)
    {
        $student = Student::findOrFail($student_id);
        // Cek apakah sudah ada data sebelumnya (untuk ditampilkan di form)
        $attendance = Attendance::where('student_id', $student_id)
                                ->where('semester', 'ganjil') // Default ganjil dulu
                                ->first();

        return view('attendances.create', compact('student', 'attendance'));
    }

    // 2. Simpan Data (Pakai updateOrCreate agar tidak duplikat)
    public function store(Request $request, $student_id)
    {
        Attendance::updateOrCreate(
            [
                'student_id' => $student_id, 
                'semester' => $request->semester
            ],
            [
                'sakit' => $request->sakit,
                'izin' => $request->izin,
                'alpa' => $request->alpa,
                'catatan' => $request->catatan,
            ]
        );

        return redirect()->route('grades.index')->with('success', 'Data Kehadiran & Catatan berhasil disimpan!');
    }
}