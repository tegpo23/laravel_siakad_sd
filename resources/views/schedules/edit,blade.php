@extends('layouts.admin')

@section('content')
<div class="card shadow mb-4" style="max-width: 700px;">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Edit Jadwal</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('schedules.update', $schedule->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="fw-bold">Hari</label>
                    <select name="day" class="form-control" required>
                        @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $hari)
                            <option value="{{ $hari }}" {{ $schedule->day == $hari ? 'selected' : '' }}>{{ $hari }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="fw-bold">Kelas</label>
                    <select name="classroom_id" class="form-control" required>
                        @foreach($classrooms as $c)
                            <option value="{{ $c->id }}" {{ $schedule->classroom_id == $c->id ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="fw-bold">Jam Mulai</label>
                    <input type="time" name="start_time" class="form-control" value="{{ $schedule->start_time }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="fw-bold">Jam Selesai</label>
                    <input type="time" name="end_time" class="form-control" value="{{ $schedule->end_time }}" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="fw-bold">Mata Pelajaran</label>
                <select name="subject_id" class="form-control" required>
                    @foreach($subjects as $s)
                        <option value="{{ $s->id }}" {{ $schedule->subject_id == $s->id ? 'selected' : '' }}>
                            {{ $s->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="fw-bold">Guru Pengajar</label>
                <select name="teacher_id" class="form-control" required>
                    @foreach($teachers as $t)
                        <option value="{{ $t->id }}" {{ $schedule->teacher_id == $t->id ? 'selected' : '' }}>
                            {{ $t->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-success">Update Jadwal</button>
            <a href="{{ route('schedules.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection