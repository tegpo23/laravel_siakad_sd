@extends('layouts.admin')

@section('content')
<div class="card shadow" style="max-width: 600px; margin: 0 auto;">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Edit Data Siswa</h6>
    </div>
    <div class="card-body">
        
        <form action="{{ route('students.update', $student->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT') 

            <div class="mb-3">
                <label>NISN</label>
                <input type="number" name="nisn" class="form-control" value="{{ $student->nisn }}" required>
            </div>

            <div class="mb-3">
                <label>Nama Siswa</label>
                <input type="text" name="name" class="form-control" value="{{ $student->name }}" required>
            </div>

            <div class="mb-3">
                <label>Kelas</label>
                <select name="classroom_id" class="form-control" required>
                    @foreach($classrooms as $class)
                        <option value="{{ $class->id }}" {{ $student->classroom_id == $class->id ? 'selected' : '' }}>
                            {{ $class->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Foto Profil</label>
                
                @if($student->photo)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $student->photo) }}" width="100" class="img-thumbnail">
                    </div>
                @endif
                
                <input type="file" name="photo" class="form-control">
                <small class="text-muted">Biarkan kosong jika tidak ingin mengganti foto.</small>
            </div>

            <button type="submit" class="btn btn-primary w-100">Update Data</button>
        </form>
    </div>
</div>
@endsection