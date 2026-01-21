@extends('layouts.admin')

@section('content')
<div class="card shadow mb-4" style="max-width: 600px;">
    <div class="card-header py-3 bg-primary text-white">
        <h6 class="m-0 font-weight-bold">Tambah Mata Pelajaran</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('subjects.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label class="fw-bold">Nama Mata Pelajaran</label>
                <input type="text" name="name" class="form-control" placeholder="Contoh: Matematika" required>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('subjects.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary fw-bold">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection