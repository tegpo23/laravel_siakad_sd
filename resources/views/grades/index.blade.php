@extends('layouts.admin')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Siswa (Input Nilai)</h6>
    </div>
    <div class="card-body">
        
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $student)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->classroom->name ?? '-' }}</td>
                    <td>
                        <a href="{{ route('grades.create', $student->id) }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-pencil"></i> Input Nilai

                        <a href="{{ route('attendances.create', $student->id) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-person-lines-fill"></i> Input Absen
                    </a>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection