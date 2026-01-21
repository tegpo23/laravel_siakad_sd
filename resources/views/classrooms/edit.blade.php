@extends('layouts.admin')

@section('content')
<div class="card shadow" style="max-width: 600px; margin: 0 auto;">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Edit Kelas</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('classrooms.update', $classroom->id) }}" method="POST">
            @csrf
            @method('PUT') <div class="mb-3">
                <label>Nama Kelas</label>
                <input type="text" name="name" class="form-control" value="{{ $classroom->name }}" required>
            </div>

            <div class="mb-3">
                <label>Wali Kelas</label>
                <select name="teacher_id" class="form-control" required>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}" {{ $classroom->teacher_id == $teacher->id ? 'selected' : '' }}>
                            {{ $teacher->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
            <a href="{{ route('classrooms.index') }}" class="btn btn-secondary w-100 mt-2">Batal</a>
        </form>
    </div>
</div>
@endsection