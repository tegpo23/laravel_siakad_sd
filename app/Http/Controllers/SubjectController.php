<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    // 1. Tampilkan Semua Mapel
    public function index()
    {
        $subjects = Subject::all();
        return view('subjects.index', compact('subjects'));
    }

    // 2. Tampilkan Form Tambah (INI YANG KEMARIN HILANG)
    public function create()
    {
        // Pastikan kamu sudah membuat file: resources/views/subjects/create.blade.php
        return view('subjects.create');
    }

    // 3. Simpan Mapel Baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        Subject::create([
            'name' => $request->name
        ]);

        return redirect()->route('subjects.index')->with('success', 'Mapel berhasil ditambahkan');
    }

    // 4. Tampilkan Form Edit
    public function edit($id)
    {
        $subject = Subject::findOrFail($id);
        return view('subjects.edit', compact('subject'));
    }

    // 5. Update Mapel
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);
        
        $subject = Subject::findOrFail($id);
        $subject->update([
            'name' => $request->name
        ]);

        return redirect()->route('subjects.index')->with('success', 'Mapel berhasil diperbarui');
    }

    // 6. Hapus Mapel
    public function destroy($id)
    {
        try {
            $subject = Subject::findOrFail($id);
            $subject->delete();
            return redirect()->route('subjects.index')->with('success', 'Mapel berhasil dihapus');
        } catch (\Exception $e) {
            // Error handling jika mapel sudah dipakai di jadwal/nilai
            return back()->with('error', 'Gagal hapus! Mapel ini sedang digunakan di Jadwal atau Nilai.');
        }
    }
}