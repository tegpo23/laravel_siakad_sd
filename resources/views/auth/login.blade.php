<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIAKAD SD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            overflow: hidden;
            max-width: 900px;
            width: 100%;
            min-height: 500px;
        }
        .left-side {
            background: #1a237e; /* Warna Biru Tua mirip gambar */
            color: white;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 30px;
        }
        /* Membuat efek lengkungan putih di perbatasan */
        .left-side::after {
            content: "";
            position: absolute;
            top: 0;
            right: -50px;
            width: 100px;
            height: 120%;
            background: #fff;
            border-radius: 50%;
            transform: translateY(-10%);
        }
        .left-content {
            position: relative;
            z-index: 2; /* Agar teks di atas lengkungan */
        }
        .school-img {
            width: 100%;
            max-width: 250px;
            border-radius: 10px;
            margin-bottom: 20px;
            border: 3px solid rgba(255,255,255,0.3);
        }
        .right-side {
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .btn-custom {
            background-color: #1a237e;
            color: white;
            padding: 10px;
            font-weight: bold;
        }
        .btn-custom:hover {
            background-color: #0d155a;
            color: white;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="row login-container">
            
            <div class="col-md-6 left-side">
                <div class="left-content">
                    <img src="{{ asset('img/sekolahh.jpg') }}" class="school-img">
                    
                    <h4>SIAKAD</h4>
                    <h5>SDN NEGERI 5 JURUG</h5>
                    <p class="mt-3 text-white-50">Jl. sidowayah, ponorogo</p>
                </div>
            </div>

            <div class="col-md-6 right-side">
                <h3 class="text-center mb-4 font-weight-bold" style="color: #333;">Masuk</h3>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label text-muted">Email</label>
                        <input type="email" name="email" class="form-control py-2" placeholder="Masukkan Email" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label text-muted">Password</label>
                        <input type="password" name="password" class="form-control py-2" placeholder="Masukkan Password" required>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-custom btn-block">
                            Login
                        </button>
                    </div>

                    <div class="mt-3 text-center">
                        <small>Belum punya akun? Hubungi Admin Sekolah.</small>
                    </div>
                </form>
            </div>

        </div>
    </div>

</body>
</html>