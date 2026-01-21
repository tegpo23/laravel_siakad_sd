@extends('layouts.admin')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Jadwal Pelajaran</h1>
    
    {{-- PERBAIKAN 1: Tambahkan '|| ... == kepsek' --}}
    @if(auth()->user()->role == 'admin' || auth()->user()->role == 'kepsek')
        <a href="{{ route('schedules.create') }}" class="btn btn-sm btn-primary shadow-sm">
            <i class="bi bi-plus-lg"></i> Tambah Jadwal
        </a>
    @endif
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Data Jadwal</h6>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped" width="100%" cellspacing="0">
                <thead class="table-dark">
                    <tr>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Kelas</th>
                        <th>Mapel</th>
                        <th>Guru</th>
                        
                        {{-- PERBAIKAN 2: Tambahkan '|| ... == kepsek' --}}
                        @if(auth()->user()->role == 'admin' || auth()->user()->role == 'kepsek')
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($schedules as $schedule)
                    <tr>
                        <td class="fw-bold">{{ $schedule->day }}</td>
                        <td>{{ date('H:i', strtotime($schedule->start_time)) }} - {{ date('H:i', strtotime($schedule->end_time)) }}</td>
                        <td><span class="badge bg-info">{{ $schedule->classroom->name ?? '-' }}</span></td>
                        <td>{{ $schedule->subject->name ?? '-' }}</td>
                        <td>{{ $schedule->teacher->name ?? '-' }}</td>
                        
                        {{-- PERBAIKAN 3: Tambahkan '|| ... == kepsek' --}}
                        @if(auth()->user()->role == 'admin' || auth()->user()->role == 'kepsek')
                            <td>
                                <a href="{{ route('schedules.edit', $schedule->id) }}" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('schedules.destroy', $schedule->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection