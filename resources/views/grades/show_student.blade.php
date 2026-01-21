@extends('layouts.admin')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Nilai Saya: {{ $student->name }}</h6>
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            Kelas: {{ $student->classroom->name ?? '-' }} | NISN: {{ $student->nisn }}
        </div>

        <table class="table table-bordered">
            <thead class="bg-primary text-white">
                <tr>
                    <th>Mata Pelajaran</th>
                    <th>Semester</th>
                    <th>Tugas</th>
                    <th>UTS</th>
                    <th>UAS</th>
                    <th>Nilai Akhir</th>
                </tr>
            </thead>
            <tbody>
                @forelse($grades as $grade)
                <tr>
                    <td>{{ $grade->subject->name }}</td>
                    <td>{{ ucfirst($grade->semester) }}</td>
                    <td>{{ $grade->tugas }}</td>
                    <td>{{ $grade->uts }}</td>
                    <td>{{ $grade->uas }}</td>
                    <td class="fw-bold">{{ $grade->nilai_akhir }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada nilai yang diinput.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection