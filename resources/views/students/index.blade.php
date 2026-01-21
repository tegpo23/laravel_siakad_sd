@extends('layouts.admin')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Data Siswa</h6>
        <a href="{{ route('students.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Tambah Siswa
        </a>
    </div>
    <div class="card-body">
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th width="5%">No</th>
                    <th width="10%">Foto</th> <th>NISN</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th width="15%">Aksi</th> </tr>
            </thead>
            <tbody>
                @foreach($students as $index => $student)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    
                    <td class="text-center">
                        @if($student->photo)
                            <img src="{{ asset('storage/' . $student->photo) }}" width="40" height="40" class="rounded-circle" style="object-fit: cover; border: 1px solid #ddd;">
                        @else
                            <img src="https://via.placeholder.com/40" class="rounded-circle" alt="No Photo">
                        @endif
                    </td>

                    <td>{{ $student->nisn }}</td>
                    <td>{{ $student->name }}</td>
                    <td>
                        <span class="badge bg-primary">
                            {{ $student->classroom->name ?? 'Belum ada kelas' }}
                        </span>
                    </td>
                    
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            
                            <form action="{{ route('students.destroy', $student->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data siswa ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection