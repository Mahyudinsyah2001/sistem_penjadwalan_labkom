<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SISTEM PENJADWALAN PRAKTIKUM LAB</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Styles -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <!-- Custom CSS -->
    <style>
        body {
            font-family: 'Figtree', sans-serif;
            background: #f3f4f6;
            color: #333;
        }
        .container-hero {
            max-width: 960px;
            margin: auto;
            padding: 2rem;
        }
        .navbar-container {
            width: 100%;
            padding: 1rem 2rem;
            background: #fff;
            border-bottom: 1px solid #eaeaea;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
        }
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 960px;
            margin: auto;
        }
        .navbar a {
            color: #007bff;
            font-weight: 600;
            text-decoration: none;
            margin: 0 0.5rem;
        }
        .navbar a.gray {
            color: #666;
        }
        .header-content {
            margin-top: 6rem; /* Adjusted for navbar height */
            display: flex;
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
        }
        .header-content h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        .header-content p {
            font-size: 1.125rem;
            color: #666;
            margin-bottom: 2rem;
        }
        .btn-primary, .btn-primary:visited, .btn-primary:active, .btn-primary:focus {
            background-color: #4fc3f7 !important;
            border-color: #4fc3f7 !important;
            color: #fff !important;
        }
        .btn-primary:hover {
            background-color: #29b6f6 !important;
            border-color: #29b6f6 !important;
            color: #fff !important;
        }
        /* Centering text */
        .text-center {
            text-align: center;
        }
    </style>
    <script>
        function submitForm() {
            document.getElementById('filterForm').submit();
        }
    </script>
</head>

<body>
    <div class="navbar-container">
        <div class="navbar">
            <div class="navbar-left">
                {{-- <h3 class="text-bold">PENJADWALAN LAB</h3> --}}
            </div>
            <div class="navbar-right d-flex align-items-center">
                @if (Route::has('login'))
                    @auth
                        @if (Auth::user()->roles == 'admin')
                            <a href="{{ url('/home') }}" class="gray">Home</a>
                        @else
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                            <a href="#" class="btn btn-primary" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}">Log in</a>
                    @endauth
                @endif
            </div>
        </div>
    </div>

    <div class="container-hero mt-5">
        <div class="header-content mb-5 d-flex flex-column flex-md-row align-items-center justify-content-between">
            <div class="text-center text-md-start flex-grow-1">
                <h2 class="fw-bold">Selamat Datang Pada Penjadwalan Praktikum Laboraturium bio kimia</h2>
                <p>Sistem ini dibuat untuk memudahkan kepala laboratorium dalam mengelola jadwal praktikum secara efisien. Melalui sistem ini, pengguna dapat meninjau dan memilih jadwal yang paling sesuai dengan kebutuhan mereka..</p>
            </div>
            <div class="text-center ms-md-4 mt-3 mt-md-0 flex-shrink-0" style="min-width:130px;">
                <img src="{{ asset('/assets/img/illustrations/kimia.png') }}" width="120" class="img-fluid" alt="kimia">
            </div>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <div class="card-header">
                <form id="filterForm" method="GET" action="{{ route('welcome.index') }}">
                    <div class="row">
                        <div class="col-md-4">
                            <select name="tahun_akademik" class="form-select" onchange="submitForm()">
                                <option value="">Pilih Tahun Akademik</option>
                                @foreach ($allTahunAkademik as $tahun)
                                    <option value="{{ $tahun->id }}" {{ $tahun->id == $tahunAkademik ? 'selected' : '' }}>{{ $tahun->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th scope="col">Hari</th>
                            <th scope="col">Jam</th>
                            <th scope="col">Laboratorium</th>
                            <th scope="col">Penggunaan/Mata_Kuliah</th>
                            <th scope="col">asisten</th>
                            <th scope="col">Prodi</th>
                            <th scope="col">Tahun Akademik</th>
                            <th scope="col">Tanggal_Mulai</th>
                            <th scope="col">Tanggal_Selesai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($jadwal as $schedule)
                            <tr>
                                <td>{{ $schedule->hari }}</td>
                                <td>{{ $schedule->jam }}</td>
                                <td>{{ $schedule->laboratorium->nama }}</td>
                                <td>{{ $schedule->penggunaan }}</td>
                                <td>{{ $schedule->asisten->nama }}</td>
                                <td>{{ $schedule->prodi }}</td>
                                <td>{{ $schedule->tahunAkademik->nama }}</td>
                                <td>{{ $schedule->tanggal_mulai }}</td>
                                <td>{{ $schedule->tanggal_selesai }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
