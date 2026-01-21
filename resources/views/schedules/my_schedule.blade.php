@extends('layouts.admin')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Jadwal Pelajaran Saya</h1>
</div>

<div class="card shadow mb-4 border-left-primary">
    <div class="card-body">
        <div class="row no-gutters align-items-center">
            <div class="col mr-2">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                    Kelas Saat Ini</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                    {{ $student->classroom->name ?? 'Belum Masuk Kelas' }}
                </div>
            </div>
            <div class="col-auto">
                <i class="bi bi-shop-window fa-2x text-gray-300"></i>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 bg-primary text-white">
        <h6 class="m-0 font-weight-bold">Daftar Mata Pelajaran</h6>
    </div>
    <div class="card-body">
        @if($schedules->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-calendar-x text-gray-300" style="font-size: 3rem;"></i>
                <p class="mt-3 text-muted">Belum ada jadwal pelajaran untuk kelas ini.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead class="table-dark">
                        <tr>
                            <th width="15%">Hari</th>
                            <th width="20%">Waktu</th>
                            <th>Mata Pelajaran</th>
                            <th>Guru Pengajar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($schedules as $schedule)
                        <tr>
                            <td class="font-weight-bold">{{ $schedule->day }}</td>
                            <td>
                                <span class="badge badge-secondary" style="font-size: 0.9em;">
                                    {{ date('H:i', strtotime($schedule->start_time)) }} - {{ date('H:i', strtotime($schedule->end_time)) }}
                                </span>
                            </td>
                            <td class="text-primary font-weight-bold">{{ $schedule->subject->name ?? '-' }}</td>
                            <td>
                                {{ $schedule->teacher->name ?? '-' }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection