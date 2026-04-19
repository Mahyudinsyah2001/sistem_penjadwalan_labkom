@extends('layouts.landing')
@section('content')
<style>
    .landing-bg {
        background: linear-gradient(120deg, #e3f2fd 60%, #bbdefb 100%), url('{{ asset('assets/img/illustrations/Lab.jpeg') }}') no-repeat right center;
        background-size: cover;
        border-radius: 2rem;
        box-shadow: 0 0 30px #1976d233;
        min-height: 480px;
    }
    .landing-title {
        color: #1976d2;
        font-weight: 700;
        font-size: 2.5rem;
        line-height: 1.2;
    }
    .landing-desc {
        color: #333;
        font-size: 1.2rem;
        margin-bottom: 2rem;
    }
    .landing-btns .btn {
        min-width: 140px;
        font-size: 1.1rem;
    }
    @media (max-width: 767px) {
        .landing-bg {
            padding: 1.5rem 1rem !important;
        }
        .landing-title {
            font-size: 2rem;
        }
        .landing-desc {
            font-size: 1rem;
        }
    }
</style>
<div class="container py-5">
    <div class="landing-bg p-5">
        <div class="row align-items-center">
            <!-- Teks di kiri, setengah kolom -->
            <div class="col-md-6 mb-4 mb-md-0">
                <h1 class="landing-title mb-3">Selamat Datang di Sistem Penjadwalan Laboratorium</h1>
                <p class="landing-desc">Kelola jadwal laboratorium, asisten, dan kegiatan akademik dengan mudah dan modern.</p>
                <div class="landing-btns mt-4 d-flex gap-3 flex-wrap">
                    <a href="{{ route('login') }}" class="btn btn-lg btn-primary shadow">Login</a>
                    <a href="#jadwal" class="btn btn-lg btn-outline-primary">Lihat Jadwal</a>
                </div>
            </div>
            <!-- Logo di kanan, setengah kolom dengan ukuran besar -->
            <div class="col-md-6 d-flex justify-content-center justify-content-md-end">
                <img src="{{ asset('assets/img/illustrations/kimia.png') }}" alt="kimia" style="height: 340px; width: auto; border-radius: 1rem;  padding: 8px;">
            </div>
        </div>
    </div>
    @if(session('logout'))
    <div class="row justify-content-center mt-4">
        <div class="col-md-8">
            <div class="alert alert-success text-center shadow" style="font-size:1.1rem;">
                <strong>Anda telah logout.</strong> Jadwal laboratorium yang sudah dibuat tetap dapat dilihat pada tabel di bawah ini.
            </div>
        </div>
    </div>
    @endif
    <div class="row mt-5" id="jadwal">
        <div class="col-12">
            <h2 class="mb-4" style="color:#1976d2;">Jadwal Laboratorium</h2>
            <div class="card shadow border-0">
                <div class="card-body">
                    @include('landingpage_jadwal')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
