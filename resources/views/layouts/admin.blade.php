<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Sistem Informasi Akademik SD">
    <meta name="author" content="">

    <title>SIAKAD SD NEGERI 5 JURUG</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <link href="https://startbootstrap.github.io/startbootstrap-sb-admin-2/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body id="page-top">

    <div id="wrapper">

        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('dashboard') }}">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="sidebar-brand-text mx-3">SIAKAD <sup>SD</sup></div>
            </a>

            <hr class="sidebar-divider my-0">

            <li class="nav-item {{ request()->is('dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>

            @if(auth()->user()->role == 'admin' || auth()->user()->role == 'kepsek')
            <hr class="sidebar-divider">
            <div class="sidebar-heading">Data Master</div>

            <li class="nav-item {{ request()->is('users*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('users.index') }}">
                    <i class="fas fa-fw fa-users-cog"></i>
                    <span>Data User</span></a>
            </li>
            
            <li class="nav-item {{ request()->is('teachers*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('teachers.index') }}">
                    <i class="fas fa-fw fa-chalkboard-teacher"></i>
                    <span>Data Guru</span></a>
            </li>

            <li class="nav-item {{ request()->is('classrooms*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('classrooms.index') }}">
                    <i class="fas fa-fw fa-building"></i>
                    <span>Data Kelas</span></a>
            </li>

            <li class="nav-item {{ request()->is('subjects*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('subjects.index') }}">
                    <i class="fas fa-fw fa-book"></i>
                    <span>Data Mata Pelajaran</span></a>
            </li>
            @endif

            @if(auth()->user()->role == 'admin' || auth()->user()->role == 'guru' || auth()->user()->role == 'kepsek')
            <hr class="sidebar-divider">
            <div class="sidebar-heading">Akademik</div>

            <li class="nav-item {{ request()->is('students*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('students.index') }}">
                    <i class="fas fa-fw fa-user-graduate"></i>
                    <span>Data Siswa</span></a>
            </li>

            <li class="nav-item {{ request()->is('schedules*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('schedules.index') }}">
                    <i class="fas fa-fw fa-calendar-alt"></i>
                    <span>Jadwal Pelajaran</span></a>
            </li>
            @endif

            @if(auth()->user()->role == 'admin' || auth()->user()->role == 'guru')
            <hr class="sidebar-divider">
            <div class="sidebar-heading">Penilaian</div>

            <li class="nav-item {{ request()->is('grades*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('grades.index') }}">
                    <i class="fas fa-fw fa-pencil-alt"></i>
                    <span>Input Nilai</span></a>
            </li>
            @endif

            @if(auth()->user()->role != 'siswa')
            <li class="nav-item {{ request()->is('rapor*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('reports.index') }}">
                    <i class="fas fa-fw fa-print"></i>
                    <span>Cetak Rapor</span></a>
            </li>
            @endif

            @if(auth()->user()->role == 'siswa')
            <hr class="sidebar-divider">
            <div class="sidebar-heading">Menu Siswa</div>

            <li class="nav-item {{ request()->routeIs('my.schedule') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('my.schedule') }}">
                    <i class="fas fa-fw fa-calendar"></i>
                    <span>Jadwal Saya</span></a>
            </li>

            <li class="nav-item {{ request()->routeIs('my.grades') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('my.grades') }}">
                    <i class="fas fa-fw fa-star"></i>
                    <span>Lihat Nilai</span></a>
            </li>
            @endif

            <hr class="sidebar-divider d-none d-md-block">

            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <div id="content-wrapper" class="d-flex flex-column">

            <div id="content">

                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <ul class="navbar-nav ml-auto">

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                    {{ auth()->user()->name }} 
                                    <span class="badge badge-primary ml-1">{{ ucfirst(auth()->user()->role) }}</span>
                                </span>
                                
                                @if(auth()->user()->photo)
                                    <img class="img-profile rounded-circle" src="{{ asset('storage/' . auth()->user()->photo) }}" style="object-fit: cover;">
                                @else
                                    <img class="img-profile rounded-circle" src="https://startbootstrap.github.io/startbootstrap-sb-admin-2/img/undraw_profile.svg">
                                @endif
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profil Saya
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <div class="container-fluid">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    @yield('content')
                </div>
                </div>
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; SIAKAD SD Negeri 5 Jurug 2025</span>
                    </div>
                </div>
            </footer>
            </div>
        </div>
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Yakin ingin keluar?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Pilih "Logout" di bawah jika Anda ingin mengakhiri sesi ini.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-primary" type="submit">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://startbootstrap.github.io/startbootstrap-sb-admin-2/vendor/jquery/jquery.min.js"></script>
    <script src="https://startbootstrap.github.io/startbootstrap-sb-admin-2/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="https://startbootstrap.github.io/startbootstrap-sb-admin-2/vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="https://startbootstrap.github.io/startbootstrap-sb-admin-2/js/sb-admin-2.min.js"></script>

</body>
</html>