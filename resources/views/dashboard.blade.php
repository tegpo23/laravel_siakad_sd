@extends('layouts.admin')

@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        @if(auth()->user()->role == 'kepsek')
            Dashboard Kepala Sekolah
        @elseif(auth()->user()->role == 'admin')
            Dashboard Admin
        @elseif(auth()->user()->role == 'guru')
            Dashboard Guru
        @else
            Dashboard Siswa
        @endif
    </h1>
    <span class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-calendar fa-sm text-white-50"></i> {{ date('d F Y') }}
    </span>
</div>

{{-- BAGIAN ADMIN & KEPSEK --}}
@if(auth()->user()->role == 'admin' || auth()->user()->role == 'kepsek')
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Siswa</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ \App\Models\Student::count() }}</div>
                        </div>
                        <div class="col-auto"><i class="bi bi-people-fill fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Guru</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ \App\Models\User::where('role', 'guru')->count() }}</div>
                        </div>
                        <div class="col-auto"><i class="bi bi-person-badge-fill fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Kelas</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ \App\Models\Classroom::count() }}</div>
                        </div>
                        <div class="col-auto"><i class="bi bi-building fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Mata Pelajaran</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ \App\Models\Subject::count() }}</div>
                        </div>
                        <div class="col-auto"><i class="bi bi-book-half fa-2x text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body bg-white">
            <h4>Selamat Datang, {{ auth()->user()->name }}!</h4>
            <p>Anda login sebagai <span class="badge bg-primary text-white">{{ ucfirst(auth()->user()->role) }}</span>. 
               Silakan gunakan menu di samping untuk mengelola data akademik sekolah.</p>
        </div>
    </div>
@endif


{{-- BAGIAN KHUSUS GURU --}}
@if(auth()->user()->role == 'guru')
    <div class="card shadow mb-4" style="max-width: 800px;">
        <div class="card-header py-3 bg-primary text-white">
            <h6 class="m-0 font-weight-bold">Profil Guru (Wali Kelas)</h6>
        </div>
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-4 text-center">
                    @if(auth()->user()->photo)
                        <img src="{{ asset('storage/' . auth()->user()->photo) }}" class="rounded-circle img-thumbnail" style="width: 150px; height: 150px; object-fit: cover;">
                    @else
                        <img src="https://via.placeholder.com/150" class="rounded-circle img-thumbnail">
                    @endif
                </div>
                
                <div class="col-md-8">
                    <h3 class="font-weight-bold text-dark">{{ auth()->user()->name }}</h3>
                    <span class="badge bg-success mb-3 text-white">Guru / Wali Kelas</span>
                    
                    <table class="table table-sm table-borderless table-striped" style="font-size: 0.95rem;">
                        <tr><td width="30%" class="fw-bold">NIP</td><td>: {{ auth()->user()->nip ?? '-' }}</td></tr>
                        <tr><td class="fw-bold">NUPTK</td><td>: {{ auth()->user()->nuptk ?? '-' }}</td></tr>
                        <tr><td class="fw-bold">NIK</td><td>: {{ auth()->user()->nik ?? '-' }}</td></tr>
                        <tr><td>Jenis Kelamin</td><td>: {{ auth()->user()->gender ?? '-' }}</td></tr>
                        <tr><td>Nomor WA</td><td>: {{ auth()->user()->no_wa ?? '-' }}</td></tr>
                        <tr><td>Email</td><td>: {{ auth()->user()->email }}</td></tr>
                        
                        {{-- PERBAIKAN DI SINI: Kelas Binaan jadi Putih Terang --}}
                        <tr>
                            <td>Kelas Binaan</td>
                            <td>: 
                                @php
                                    $myClass = \App\Models\Classroom::where('teacher_id', auth()->user()->id)->first();
                                @endphp
                                
                                @if($myClass)
                                    <span class="badge badge-primary text-white shadow-sm px-3 py-2" style="font-size: 1em;">
                                        {{ $myClass->name }}
                                    </span>
                                @else
                                    <span class="badge badge-secondary text-white px-3 py-1">Belum ditentukan</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                    
                    <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-primary mt-2">
                        <i class="bi bi-pencil"></i> Edit Profil Saya
                    </a>
                </div>
            </div>
        </div>
    </div>
@endif


{{-- BAGIAN KHUSUS SISWA --}}
@if(auth()->user()->role == 'siswa')
    @php
        $siswa = \App\Models\Student::where('name', auth()->user()->name)->first();
    @endphp

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-gradient-primary">
                    <h6 class="m-0 font-weight-bold text-white">Biodata Saya</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center mb-3">
                            @if(auth()->user()->photo)
                                <img src="{{ asset('storage/' . auth()->user()->photo) }}" class="img-fluid rounded-circle shadow" style="width: 150px; height: 150px; object-fit: cover;">
                            @else
                                <img src="https://via.placeholder.com/150" class="img-fluid rounded-circle shadow">
                            @endif
                            <div class="mt-3">
                                <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-info btn-block">
                                    <i class="bi bi-pencil-square"></i> Edit Profil
                                </a>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <h4 class="font-weight-bold text-dark">{{ auth()->user()->name }}</h4>
                            <p class="text-muted mb-4"><i class="bi bi-person-vcard"></i> Siswa SD Negeri 5 Jurug</p>
                            
                            <table class="table table-borderless table-sm">
                                <tr>
                                    <th width="30%">NISN</th>
                                    <td>: <span class="badge badge-light text-dark border px-2">{{ $siswa->nisn ?? 'Belum ada' }}</span></td>
                                </tr>
                                <tr>
                                    <th>Kelas</th>
                                    <td>: <span class="badge bg-success text-white px-2">{{ $siswa->classroom->name ?? 'Belum Masuk Kelas' }}</span></td>
                                </tr>
                                <tr>
                                    <th>Jenis Kelamin</th>
                                    <td>: {{ $siswa->gender ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Alamat</th>
                                    <td>: {{ $siswa->address ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Info Akademik</h6>
                </div>
                <div class="card-body text-center">
                    <i class="bi bi-mortarboard text-gray-300 mb-3" style="font-size: 4rem;"></i>
                    <h5 class="font-weight-bold">Semester Ganjil</h5>
                    <p class="text-muted">Tahun Ajaran 2025/2026</p>
                    <hr>
                    <div class="d-grid gap-2">
                        <a href="{{ route('my.schedule') }}" class="btn btn-primary">
                            <i class="bi bi-calendar-check"></i> Cek Jadwal
                        </a>
                        <a href="{{ route('my.grades') }}" class="btn btn-success">
                            <i class="bi bi-card-list"></i> Lihat Nilai
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif

@endsection