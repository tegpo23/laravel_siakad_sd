@extends('layouts.admin')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Data Kelas</h6>
        <a href="{{ route('classrooms.create') }}" class="btn btn-primary btn-sm">Tambah Kelas</a>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nama Kelas</th>
                    <th>Wali Kelas</th>
                    <th width="20%">Aksi</th> </tr>
            </thead>
            <tbody>
                @foreach($classrooms as $c)
                <tr>
                    <td>{{ $c->name }}</td>
                    <td>{{ $c->teacher->name ?? 'Belum ada' }}</td>
                    <td>
                        <a href="{{ route('classrooms.edit', $c->id) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i> Edit
                        </a>

                        <form action="{{ route('classrooms.destroy', $c->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus kelas ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        </table>
    </div>
</div>
@endsection