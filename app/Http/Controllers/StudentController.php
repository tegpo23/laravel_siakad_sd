<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Classroom;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    
// 1. Tampilkan Halaman Edit
public function edit($id)
{
    $student = Student::findOrFail($id);
    $classrooms = Classroom::all(); // Butuh data kelas untuk dropdown
    return view('students.edit', compact('student', 'classrooms'));
}

// 2. Proses Update Data
public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'photo' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->all();

        // Logika Update Foto
        if ($request->hasFile('photo')) {
            
            
            $path = $request->file('photo')->store('students', 'public');
            $data['photo'] = $path;
        }

        $student->update($data);

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil diupdate');
    }


// 3. Proses Hapus Data
public function destroy($id)
{
    $student = Student::findOrFail($id);
    $student->delete();

    return redirect()->route('students.index')->with('success', 'Data siswa berhasil dihapus!');
}
    // Menampilkan daftar siswa
public function index()
    {
        
        if (auth()->user()->role == 'admin' || auth()->user()->role == 'kepsek') {
            $students = Student::with('classroom')->get();
        } 
        
        // Logika Guru tetap sama (Hanya lihat kelasnya sendiri)
        elseif (auth()->user()->role == 'guru') {
            $kelasGuru = \App\Models\Classroom::where('teacher_id', auth()->user()->id)->first();

            if ($kelasGuru) {
                $students = Student::where('classroom_id', $kelasGuru->id)->get();
            } else {
                $students = collect([]); 
            }
        } 
        
        else {
            $students = collect([]);
        }

        return view('students.index', compact('students'));
    }
    

    // Menampilkan form tambah siswa
    public function create()
    {
        // Kita butuh data kelas untuk pilihan dropdown
        $classrooms = Classroom::all(); 
        return view('students.create', compact('classrooms'));
    }

    // Menyimpan data siswa ke database
    public function store(Request $request)
        {
            // Validasi
            $request->validate([
                'nisn' => 'required|unique:students',
                'name' => 'required',
                'classroom_id' => 'required',
                'photo' => 'image|mimes:jpeg,png,jpg|max:2048' // Validasi Foto
            ]);

            // Siapkan data selain foto
            $data = $request->all();

            // Cek apakah ada file foto yang diupload?
            if ($request->hasFile('photo')) {
                // Simpan ke folder public/storage/students
                $path = $request->file('photo')->store('students', 'public');
                $data['photo'] = $path;
            }

            Student::create($data);

            return redirect()->route('students.index')->with('success', 'Siswa berhasil ditambahkan');
        }
}
