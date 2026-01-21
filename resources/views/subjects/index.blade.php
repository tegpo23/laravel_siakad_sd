@extends('layouts.admin')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Data Mata Pelajaran</h1>
    
    {{-- PERBAIKAN: Gunakan <a> agar pindah halaman, BUKAN <button> --}}
    @if(auth()->user()->role == 'admin' || auth()->user()->role == 'kepsek')
        <a href="{{ route('subjects.create') }}" class="btn btn-sm btn-primary shadow-sm">
            <i class="bi bi-plus-lg"></i> Tambah Mapel
        </a>
    @endif
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Mata Pelajaran</h6>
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
                        <th width="10%">No</th>
                        <th>Nama Mata Pelajaran</th>
                        
                        @if(auth()->user()->role == 'admin' || auth()->user()->role == 'kepsek')
                            <th width="20%">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($subjects as $index => $subject)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-bold">{{ $subject->name }}</td>
                        
                        @if(auth()->user()->role == 'admin' || auth()->user()->role == 'kepsek')
                            <td>
                                <a href="{{ route('subjects.edit', $subject->id) }}" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('subjects.destroy', $subject->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus mapel ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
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