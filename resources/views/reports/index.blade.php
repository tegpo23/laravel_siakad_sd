@extends('layouts.admin')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Cetak Rapor Siswa</h6>
    </div>
    <div class="card-body">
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
                        <a href="{{ route('reports.pdf', [$student->id, 'ganjil']) }}" class="btn btn-danger btn-sm" target="_blank">
                            <i class="bi bi-file-pdf"></i> PDF Ganjil
                        </a>
                        <a href="{{ route('reports.pdf', [$student->id, 'genap']) }}" class="btn btn-danger btn-sm" target="_blank">
                            <i class="bi bi-file-pdf"></i> PDF Genap
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection