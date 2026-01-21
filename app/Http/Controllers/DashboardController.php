<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;    
use App\Models\Classroom;  
use App\Models\Subject;    

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Hitung data otomatis
        $totalSiswa = Student::count();
        $totalKelas = Classroom::count();
        $totalMapel = Subject::count();

        // 2. Kirim data ke tampilan dashboard
        return view('dashboard', compact('totalSiswa', 'totalKelas', 'totalMapel'));
    }
}