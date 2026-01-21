@extends('layouts.admin')

@section('content')
<div class="card shadow mb-4" style="max-width: 800px; margin: 0 auto;">
    <div class="card-header py-3 bg-success text-white">
        <h6 class="m-0 font-weight-bold">Edit Profil Saya</h6>
    </div>
    <div class="card-body">
        
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-4 text-center mb-3">
                    @if($user->photo)
                        <img src="{{ asset('storage/' . $user->photo) }}" class="img-thumbnail rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                    @else
                        <img src="https://via.placeholder.com/150" class="img-thumbnail rounded-circle mb-3">
                    @endif
                    
                    <div class="form-group text-left">
                        <label class="small fw-bold">Ganti Foto</label>
                        <input type="file" name="photo" class="form-control form-control-sm">
                    </div>
                </div>

                <div class="col-md-8">
                    
                    <div class="mb-3">
                        <label class="fw-bold">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                    </div>

                    @if(auth()->user()->role == 'guru')
                        <hr>
                        <h6 class="text-primary font-weight-bold mb-3">Data Administrasi Guru</h6>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">NIP</label>
                                <input type="number" name="nip" class="form-control" value="{{ $user->nip }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">NUPTK</label>
                                <input type="number" name="nuptk" class="form-control" value="{{ $user->nuptk }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">NIK (KTP)</label>
                                <input type="number" name="nik" class="form-control" value="{{ $user->nik }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control" value="{{ $user->tempat_lahir }}">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Jenis Kelamin</label>
                                <select name="gender" class="form-control">
                                    <option value="">-- Pilih --</option>
                                    <option value="Laki-laki" {{ $user->gender == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" {{ $user->gender == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Tanggal Lahir</label>
                                <input type="date" name="tgl_lahir" class="form-control" value="{{ $user->tgl_lahir }}">
                            </div>
                        </div>
                    @endif


                    @if(auth()->user()->role == 'siswa')
                        @php
                            $dataSiswa = \App\Models\Student::where('name', auth()->user()->name)->first();
                        @endphp

                        <hr>
                        <h6 class="text-info font-weight-bold mb-3">Biodata Siswa</h6>

                        <div class="mb-3">
                            <label class="fw-bold text-danger">NISN (Tidak dapat diubah)</label>
                            <input type="text" class="form-control bg-light" value="{{ $dataSiswa->nisn ?? '-' }}" readonly>
                            <small class="text-muted">Jika NISN salah, lapor ke Pak Guru.</small>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Jenis Kelamin</label>
                                <select name="gender" class="form-control">
                                    <option value="">-- Pilih --</option>
                                    <option value="Laki-laki" {{ ($dataSiswa->gender ?? '') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" {{ ($dataSiswa->gender ?? '') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Tanggal Lahir</label>
                                <input type="date" name="tgl_lahir" class="form-control" value="{{ $user->tgl_lahir }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="fw-bold">Alamat Lengkap</label>
                            <textarea name="address" class="form-control" rows="3">{{ $dataSiswa->address ?? '' }}</textarea>
                        </div>
                    @endif


                    <div class="mb-3">
                        <label class="fw-bold">Nomor WhatsApp</label>
                        <input type="text" name="no_wa" class="form-control" value="{{ $user->no_wa }}">
                    </div>

                    <div class="mb-3">
                        <label class="fw-bold">Password Baru <small class="text-danger">(Kosongkan jika tidak ingin ganti)</small></label>
                        <input type="password" name="password" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-success w-100 fw-bold">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection