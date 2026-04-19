@extends('layouts.dashboard')

@section('content')
    <style>
        /* Tambahan desain dashboard modern */
        .dashboard-welcome-admin {
            background: linear-gradient(90deg, #1976d2 60%, #43b26c 100%);
            border-radius: 22px;
            color: #fff;
            margin-bottom: 32px;
            box-shadow: 0 6px 24px rgba(25,118,210,0.13);
            padding: 32px 32px 24px 32px;
            position: relative;
            overflow: hidden;
        }
        .dashboard-welcome-admin .welcome-title {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .dashboard-welcome-admin .welcome-date {
            font-size: 1.1rem;
            margin-bottom: 8px;
        }
        .dashboard-welcome-admin .welcome-quote {
            font-style: italic;
            opacity: 0.9;
        }
        .dashboard-welcome-admin .dashboard-welcome-img {
            position: absolute;
            right: 32px;
            bottom: 0;
            width: 120px;
            opacity: 0.18;
        }
        .dashboard-card {
            border-radius: 22px;
            min-width: 260px;
            max-width: 320px;
            box-shadow: 0 6px 24px rgba(25,118,210,0.13);
            transition: transform 0.18s, box-shadow 0.18s;
            cursor: pointer;
            background: #fff;
        }
        .dashboard-card:hover {
            transform: translateY(-6px) scale(1.03);
            box-shadow: 0 12px 32px rgba(25,118,210,0.18);
        }
        .dashboard-icon {
            background: #fff;
            border-radius: 50%;
            width: 64px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 18px;
            box-shadow: 0 2px 12px #bbdefb;
        }
        .dashboard-title {
            font-size: 1.25rem;
            font-weight: bold;
        }
        .dashboard-desc {
            font-size: 0.98rem;
            color: #555;
        }
        .dashboard-count {
            font-size: 2.5rem;
            font-weight: bold;
            text-align: left;
        }
        .dashboard-btn {
            font-size:1.05rem; border-radius: 10px; color: #fff; margin-top: 10px;
        }
        .dashboard-row {
            display: flex;
            flex-wrap: wrap;
            gap: 32px;
            justify-content: center;
        }
        /* Responsive */
        @media (max-width: 900px) {
            .dashboard-row { flex-direction: column; align-items: center; }
        }
    </style>
    <div class="dashboard-welcome-admin mb-4 p-4 rounded shadow-lg text-white">
        @if(auth()->check())
            <div class="welcome-title">Selamat datang, {{ auth()->user()->name }}!</div>
            <div class="welcome-date">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</div>
            <div class="welcome-quote mt-2">"Kelola laboratorium dengan inovasi dan semangat kolaborasi!"</div>
        @else
            <div class="welcome-title">Selamat datang di Sistem Penjadwalan Laboratorium!</div>
            <div class="welcome-date">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</div>
            <div class="welcome-quote mt-2">Silakan login untuk mengakses fitur dashboard.</div>
        @endif
    </div>
    @if (auth()->check() && (auth()->user()->roles == 'admin' || auth()->user()->roles == 'asisten'))
        <div class="dashboard-admin-modern">
            <div class="row my-4 px-3 justify-content-center" style="gap: 32px;">
                @if(auth()->user()->roles == 'admin')
                    <!-- Card Semua Jadwal dihapus -->
                    <!-- Card Asisten untuk admin saja -->
                    <div class="dashboard-card card p-4 border-0" style="background: linear-gradient(135deg, #ede9fe 60%, #7c3aed 100%);">
                        <div class="d-flex align-items-center mb-3">
                            <div class="dashboard-icon">
                                <img src="{{ asset('/assets/img/illustrations/asisten.png') }}" width="38" alt="Asisten">
                            </div>
                            <div>
                                <div class="dashboard-title" style="color:#7c3aed;">Asisten</div>
                                <div class="dashboard-desc">Kelola data asisten laboratorium</div>
                            </div>
                        </div>
                        <div class="dashboard-count" style="color:#7c3aed;">{{ \App\Models\DataAsisten::count() }}</div>
                        <a href="{{ url('/asisten') }}" class="btn dashboard-btn w-100" style="background:#7c3aed;">Lihat Data</a>
                    </div>
                @elseif(auth()->user()->roles == 'asisten')
                    <!-- Card Jadwal untuk Asisten -->
                    <div class="dashboard-card card p-4 border-0" style="background: linear-gradient(135deg, #e3f2fd 60%, #43b26c 100%); min-width:320px; max-width:600px; width:100%;">
                        <div class="d-flex align-items-center mb-3">
                            <div class="dashboard-icon" style="background:#fff; box-shadow:0 2px 12px #c8e6c9;">
                                <img src="{{ asset('/assets/img/illustrations/jadwal.png') }}" width="38" alt="Jadwal">
                            </div>
                            <div>
                                <div class="dashboard-title" style="color:#43b26c;">Jadwal Asisten</div>
                                <div class="dashboard-desc">Daftar jadwal Anda sebagai asisten laboratorium</div>
                            </div>
                        </div>
                        @if($jadwalAsisten->count())
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Hari</th>
                                            <th>Jam</th>
                                            <th>Lab</th>
                                            <th>Prodi</th>
                                            <th>Tahun Akademik</th>
                                            <th>Mulai</th>
                                            <th>Selesai</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($jadwalAsisten as $jadwal)
                                            <tr>
                                                <td>{{ $jadwal->hari }}</td>
                                                <td>{{ $jadwal->jam }}</td>
                                                <td>{{ $jadwal->laboratorium->nama ?? '-' }}</td>
                                                <td>{{ $jadwal->prodi }}</td>
                                                <td>{{ $jadwal->tahunAkademik->nama ?? '-' }}</td>
                                                <td>{{ $jadwal->tanggal_mulai }}</td>
                                                <td>{{ $jadwal->tanggal_selesai }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-muted">Belum ada jadwal yang terdaftar untuk Anda.</div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    @endif
    {{-- Hilangkan seluruh card fitur utama admin di bawah ini --}}
    {{-- ...existing code for asisten dashboard (jika ada)... --}}
@endsection
