@extends('layouts.admin')

@section('content')
<div class="card shadow" style="max-width: 800px; margin: 0 auto;">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            Input Nilai: {{ $student->name }} ({{ $student->classroom->name ?? '-' }})
        </h6>
    </div>
    <div class="card-body">
        <form action="{{ route('grades.store', $student->id) }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label class="fw-bold">Mata Pelajaran</label>
                <select name="subject_id" class="form-control" required>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="fw-bold">Semester</label>
                <select name="semester" class="form-control">
                    <option value="ganjil">Ganjil</option>
                    <option value="genap">Genap</option>
                </select>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label>Nilai Tugas</label>
                    <input type="number" name="tugas" class="form-control" min="0" max="100" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Nilai UTS</label>
                    <input type="number" name="uts" class="form-control" min="0" max="100" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Nilai UAS</label>
                    <input type="number" name="uas" class="form-control" min="0" max="100" required>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('grades.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save"></i> Simpan Nilai
                </button>
            </div>
        </form>
    </div>
</div>
@endsection