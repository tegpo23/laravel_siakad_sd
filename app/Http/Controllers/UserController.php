<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // =========================================================================
    // 1. MANAJEMEN USER (ADMIN & KEPSEK)
    // =========================================================================

    public function index() {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    public function create() {
        return view('users.create');
    }

    // --- SIMPAN USER BARU (STORE) ---
    public function store(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,guru,siswa,kepsek',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // CRUD Foto
            
            // Data tambahan boleh kosong (nullable)
            'nip' => 'nullable|numeric',
            'nisn' => 'nullable|numeric',
            'gender' => 'nullable|in:Laki-laki,Perempuan',
        ]);

        // 2. Simpan User Utama
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->role = $request->role;

        // Data Opsional
        $user->nip = $request->nip;
        $user->nuptk = $request->nuptk;
        $user->nik = $request->nik;
        $user->gender = $request->gender;
        $user->tgl_lahir = $request->tgl_lahir;
        $user->tempat_lahir = $request->tempat_lahir;
        $user->no_wa = $request->no_wa;

        // 3. LOGIKA UPLOAD FOTO
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('photos', 'public');
            $user->photo = $path;
        }

        $user->save();

        // 4. OTOMATIS BUAT DATA SISWA
        if ($user->role == 'siswa') {
            Student::create([
                'name' => $user->name,
                'nisn' => $request->nisn ?? null, // Pakai null jika kosong
                'gender' => $request->gender,
                'classroom_id' => null, // Wajib null agar tidak error foreign key
            ]);
        }

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    // --- UPDATE USER LAIN (UPDATE) ---
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $oldName = $user->name; // Simpan nama lama

        // 1. Validasi
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'role' => 'required|in:admin,guru,siswa,kepsek',
        ]);

        // 2. Update Data Dasar
        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        
        // Update Data Tambahan (Pakai if has agar tidak menimpa dengan null jika tidak dikirim)
        if($request->has('no_wa')) $user->no_wa = $request->no_wa;
        if($request->has('tgl_lahir')) $user->tgl_lahir = $request->tgl_lahir;
        if($request->has('tempat_lahir')) $user->tempat_lahir = $request->tempat_lahir;
        if($request->has('gender')) $user->gender = $request->gender;
        if($request->has('nip')) $user->nip = $request->nip;
        if($request->has('nuptk')) $user->nuptk = $request->nuptk;
        if($request->has('nik')) $user->nik = $request->nik;

        // Update Password
        if($request->filled('password')){
            $user->password = bcrypt($request->password);
        }

        // 3. LOGIKA UPDATE FOTO (Hapus lama, Upload baru)
        if ($request->hasFile('photo')) {
            // Hapus foto lama jika ada
            if($user->photo) {
                Storage::disk('public')->delete($user->photo);
            }
            // Simpan foto baru
            $path = $request->file('photo')->store('photos', 'public');
            $user->photo = $path;
        }

        $user->save();

        // 4. SINKRONISASI DATA SISWA
        if ($user->role == 'siswa') {
            $siswa = Student::where('name', $oldName)->first();
            
            if ($siswa) {
                $siswa->name = $request->name;
                $siswa->gender = $request->gender;
                if($request->has('nisn')) $siswa->nisn = $request->nisn;
                if($request->has('address')) $siswa->address = $request->address;
                $siswa->save();
            } else {
                // Jika data siswa hilang/belum ada, buat baru (Safe Guard)
                Student::create([
                    'name' => $request->name,
                    'nisn' => $request->nisn ?? null,
                    'gender' => $request->gender,
                    'classroom_id' => null
                ]);
            }
        }

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui!');
    }

    // --- HAPUS USER (DESTROY) ---
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // A. Cek keamanan
        if (auth()->user()->id == $user->id) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun sendiri!');
        }

        // B. Fix Error Hapus Guru (Set null di kelas)
        $kelasBinaan = Classroom::where('teacher_id', $user->id)->get();
        foreach ($kelasBinaan as $kelas) {
            $kelas->teacher_id = null; 
            $kelas->save();
        }

        // C. Hapus Foto Fisik
        if ($user->photo) {
            Storage::disk('public')->delete($user->photo);
        }

        // D. Hapus Data Siswa Terkait
        if ($user->role == 'siswa') {
            $student = Student::where('name', $user->name)->first();
            if ($student) {
                $student->delete();
            }
        }

        // E. Hapus User
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus!');
    }

    // =========================================================================
    // 2. FITUR EDIT PROFIL SENDIRI
    // =========================================================================

    public function editProfil()
    {
        $user = auth()->user();
        return view('users.profile', compact('user'));
    }

    public function updateProfil(Request $request)
    {
        $id = Auth::id();
        $user = User::findOrFail($id); 
        $oldName = $user->name; 

        // Validasi
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Update Data
        $user->name = $request->name;
        $user->email = $request->email;
        
        // Update data opsional
        if($request->has('no_wa')) $user->no_wa = $request->no_wa;
        if($request->has('tgl_lahir')) $user->tgl_lahir = $request->tgl_lahir;
        if($request->has('tempat_lahir')) $user->tempat_lahir = $request->tempat_lahir;
        if($request->has('gender')) $user->gender = $request->gender;
        if($request->has('nip')) $user->nip = $request->nip;
        if($request->has('nuptk')) $user->nuptk = $request->nuptk;
        if($request->has('nik')) $user->nik = $request->nik;

        if($request->filled('password')){
            $user->password = bcrypt($request->password);
        }

        // Update Foto
        if ($request->hasFile('photo')) {
            if($user->photo) Storage::disk('public')->delete($user->photo);
            $path = $request->file('photo')->store('photos', 'public');
            $user->photo = $path;
        }

        $user->save(); 

        // Update Siswa
        if ($user->role == 'siswa') {
            $siswa = Student::where('name', $oldName)->first();
            if ($siswa) {
                $siswa->name = $request->name;
                $siswa->gender = $request->gender;
                if($request->has('address')) $siswa->address = $request->address;
                $siswa->save();
            }
        }

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }

    // Lain-lain
    public function teachers()
    {
        $users = User::where('role', 'guru')->get();
        return view('users.index', compact('users'));
    }
}