<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Sistem Informasi Sekolah</title>
    <style>
        body { background-color: #f8f9fa; margin: 0; padding: 0; }
        
        .sidebar { 
            margin: 0; 
            padding: 0; 
            width: 220px; 
            background-color: #04AA6D; 
            position: fixed; 
            height: 100%; 
            overflow: auto; 
            z-index: 100;
        }
        
        .sidebar a { 
            display: block; 
            color: rgba(255,255,255,0.8); 
            padding: 16px; 
            text-decoration: none; 
            border-bottom: 1px solid rgba(255,255,255,0.05); 
            transition: 0.3s;
        }
        
        .sidebar a.active { 
            background-color: rgba(0,0,0,0.2); 
            color: white !important; 
            font-weight: bold;
            border-radius: 0;
        }

        .sidebar a:hover:not(.active) { 
            background-color: rgba(255,255,255,0.1); 
            color: white !important; 
        }
        
        .content { margin-left: 220px; padding: 0 !important; } 
        .inner-content { padding: 30px; }

        .navbar-custom {
            background-color: #04AA6D !important;
            height: 70px; 
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            border-radius: 0;
        }

        .card-stats { 
            border: none; 
            border-radius: 10px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.1); 
            transition: 0.3s; 
            background-color: #04AA6D; 
            color: white; 
            cursor: pointer; 
        }
        .card-stats h6 { color: rgba(255,255,255,0.8) !important; font-size: 0.75rem; }
        .card-stats h2 { color: white !important; font-weight: bold; }
        .card-stats:hover { 
            transform: translateY(-5px); 
            filter: brightness(1.1); 
        }

        .card-link { text-decoration: none !important; }

        @media screen and (max-width: 700px) {
            .sidebar { width: 100%; height: auto; position: relative; }
            .sidebar a { float: left; }
            .content { margin-left: 0; }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <a class="{{ Request::is('dashboard') ? 'active' : '' }}" href="{{ url('/dashboard') }}">Beranda</a>
        <a class="{{ Request::is('students*') ? 'active' : '' }}" href="{{ url('/students') }}">Data Siswa</a>
        <a class="{{ Request::is('teachers*') ? 'active' : '' }}" href="{{ url('/teachers') }}">Data Guru</a>
        <a class="{{ Request::is('courses*') ? 'active' : '' }}" href="{{ url('/courses') }}">Mata Pelajaran</a>
        <a class="{{ Request::is('batches*') ? 'active' : '' }}" href="{{ url('/batches') }}">Tahun Masuk</a>
        <a class="{{ Request::is('enrollments*') ? 'active' : '' }}" href="{{ url('/enrollments') }}">Pendaftaran</a>
        <a class="{{ Request::is('payments*') ? 'active' : '' }}" href="{{ url('/payments') }}">Pembayaran</a>
    </div>

    <div class="content">
        <div class="navbar-custom shadow-sm">
            <h3 class="mb-0" style="font-size: 1.1rem; font-weight: 600; color: white;">
                Sistem Informasi Sekolah
            </h3>
            
            <div class="d-flex align-items-center">
                <a href="{{ url('/profile') }}" class="btn btn-sm text-white px-3 mr-2 {{ Request::is('profile*') ? 'font-weight-bold shadow-sm' : '' }}" 
                   style="background-color: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.4); border-radius: 20px;">
                    <i class="fa fa-user-circle mr-1"></i> {{ Auth::user()->name }}
                </a>

                <button type="button" class="btn btn-sm text-white px-4" 
                        style="background-color: rgba(255,255,255,0.2); border: 1px solid white; border-radius: 20px;" 
                        data-toggle="modal" data-target="#logoutModal">
                    Logout
                </button>
            </div>
        </div>

        <div class="inner-content">
            @if(Request::is('dashboard'))
                <div class="row mt-4">
                    <div class="col-md-4 mb-3">
                        <a href="{{ url('/students') }}" class="card-link">
                            <div class="card card-stats p-4 text-center">
                                <h6>TOTAL SISWA</h6>
                                <h2>{{ \App\Models\Student::count() }}</h2>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="{{ url('/teachers') }}" class="card-link">
                            <div class="card card-stats p-4 text-center">
                                <h6>TOTAL GURU</h6>
                                <h2>{{ \App\Models\Teacher::count() }}</h2>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="{{ url('/courses') }}" class="card-link">
                            <div class="card card-stats p-4 text-center">
                                <h6>MATA PELAJARAN</h6>
                                <h2>{{ \App\Models\Courses::count() }}</h2>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="{{ url('/batches') }}" class="card-link">
                            <div class="card card-stats p-4 text-center">
                                <h6>TAHUN MASUK</h6>
                                <h2>{{ \App\Models\Batches::count() }}</h2>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="{{ url('/payments') }}" class="card-link">
                            <div class="card card-stats p-4 text-center">
                                <h6>PEMBAYARAN SISWA</h6>
                                <h2>{{ \App\Models\Payment::count() }}</h2>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="{{ url('/enrollments') }}" class="card-link">
                            <div class="card card-stats p-4 text-center">
                                <h6>PENDAFTARAN SISWA</h6>
                                <h2>{{ \App\Models\Enrollment::count() }}</h2>
                            </div>
                        </a>
                    </div>
                </div>
            @else
                @yield('content')
            @endif
        </div>
    </div>

    <div class="modal fade" id="logoutModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ url('/logout') }}" method="POST">
                @csrf
                <div class="modal-content border-0">
                    <div class="modal-header">
                        <h5 class="modal-title">Konfirmasi Logout</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body text-center p-4">
                        Apakah Anda yakin ingin keluar dari aplikasi?
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn text-white" style="background-color: #04AA6D;">Ya, Logout</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>

</body>
</html>