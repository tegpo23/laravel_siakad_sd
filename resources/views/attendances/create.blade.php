@extends('layouts.admin')

@section('content')
<div class="card shadow" style="max-width: 800px; margin: 0 auto;">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Input Data Pelengkap: {{ $student->name }}</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('attendances.store', $student->id) }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label class="fw-bold">Semester</label>
                <select name="semester" class="form-control">
                    <option value="ganjil">Ganjil</option>
                    <option value="genap">Genap</option>
                </select>
            </div>

            <h5 class="mt-4">A. Ketidakhadiran (Hari)</h5>
            <div class="row">
                <div class="col-md-4">
                    <label>Sakit</label>
                    <input type="number" name="sakit" class="form-control" value="{{ $attendance->sakit ?? 0 }}">
                </div>
                <div class="col-md-4">
                    <label>Izin</label>
                    <input type="number" name="izin" class="form-control" value="{{ $attendance->izin ?? 0 }}">
                </div>
                <div class="col-md-4">
                    <label>Tanpa Keterangan (Alpa)</label>
                    <input type="number" name="alpa" class="form-control" value="{{ $attendance->alpa ?? 0 }}">
                </div>
            </div>

            <h5 class="mt-4">B. Catatan Wali Kelas</h5>
            <div class="mb-3">
                <textarea name="catatan" class="form-control" rows="4" placeholder="Tulis catatan perkembangan siswa...">{{ $attendance->catatan ?? '' }}</textarea>
            </div>

            <button type="submit" class="btn btn-success w-100 mt-3">
                <i class="bi bi-save"></i> Simpan Data Pelengkap
            </button>
        </form>
    </div>
</div>
@endsection