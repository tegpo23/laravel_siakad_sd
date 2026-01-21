@extends('layouts.admin')

@section('content')
<div class="card shadow" style="max-width: 600px; margin: 0 auto;">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Tambah Kelas Baru</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('classrooms.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Nama Kelas</label>
                <input type="text" name="name" class="form-control" placeholder="Contoh: 1A" required>
            </div>
            <div class="mb-3">
                <label>Wali Kelas</label>
                <select name="teacher_id" class="form-control" required>
                    <option value="">-- Pilih Guru --</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100">Simpan Kelas</button>
        </form>
    </div>
</div>
@endsection