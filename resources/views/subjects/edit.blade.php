@extends('layouts.admin')

@section('content')
<div class="card shadow" style="max-width: 500px; margin: 0 auto;">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Edit Mata Pelajaran</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('subjects.update', $subject->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama Mata Pelajaran</label>
                <input type="text" name="name" class="form-control" value="{{ $subject->name }}" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Update Data</button>
            <a href="{{ route('subjects.index') }}" class="btn btn-secondary w-100 mt-2">Batal</a>
        </form>
    </div>
</div>
@endsection