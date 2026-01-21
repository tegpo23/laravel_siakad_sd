@extends('layouts.admin')

@section('content')
<div class="card shadow" style="max-width: 600px; margin: 0 auto;">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Tambah Siswa Baru</h6>
    </div>
    <div class="card-body">
        
        <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-3">
                <label>NISN</label>
                <input type="number" name="nisn" class="form-control" placeholder="Contoh: 123456" required>
            </div>

            <div class="mb-3">
                <label>Nama Lengkap Siswa</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Kelas</label>
                <select name="classroom_id" class="form-control" required>
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($classrooms as $class)
                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Foto Siswa</label>
                <input type="file" name="photo" class="form-control">
                <small class="text-muted">Format: jpg, png, jpeg. Maks: 2MB</small>
            </div>

            <button type="submit" class="btn btn-primary w-100">Simpan Data</button>
        </form>
    </div>
</div>
@endsection