<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\User;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    // Edit
public function edit($id)
{
    $classroom = Classroom::findOrFail($id);
    $teachers = \App\Models\User::where('role', 'guru')->get();
    return view('classrooms.edit', compact('classroom', 'teachers'));
}

// Update
public function update(Request $request, $id)
{
    $classroom = Classroom::findOrFail($id);
    $classroom->update($request->all());
    return redirect()->route('classrooms.index')->with('success', 'Kelas berhasil diupdate');
}

// Destroy
public function destroy($id)
{
    Classroom::destroy($id);
    return redirect()->route('classrooms.index')->with('success', 'Kelas dihapus');
}
    public function index() {
        $classrooms = Classroom::with('teacher')->get();
        return view('classrooms.index', compact('classrooms'));
    }

    public function create() {
        // Ambil user yang role-nya guru untuk jadi Wali Kelas
        $teachers = User::where('role', 'guru')->get();
        return view('classrooms.create', compact('teachers'));
    }

    public function store(Request $request) {
        Classroom::create($request->all());
        return redirect()->route('classrooms.index')->with('success', 'Kelas berhasil dibuat');
    }
}