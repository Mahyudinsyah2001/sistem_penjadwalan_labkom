@extends('layouts.dashboard')

@section('content')
    <div class="container mt-4">
        <div class="card shadow border-0" style="background: linear-gradient(135deg, #e3f2fd 60%, #4fc3f7 100%); border-left: 8px solid #1976d2; max-width: 700px; margin: 0 auto;">
            <div class="card-body py-4 px-4">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div><br />
                @endif
                <h1 class="mb-4" style="color:#1976d2;">Tambah Data Asisten</h1>
                <form action="{{ route('data_asistens.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="nama"><i class="fa-solid fa-user me-1"></i> Nama:</label>
                                <input type="text" name="nama" class="form-control" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="nim"><i class="fa-solid fa-id-card me-1"></i> NIM:</label>
                                <input type="text" name="nim" class="form-control" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="prodi"><i class="fa-solid fa-graduation-cap me-1"></i> Prodi:</label>
                                <select name="prodi" class="form-control" required>
                                    <option value="">Pilih Prodi</option>
                                    <option value="Bioteknologi">Bioteknologi</option>
                                    <option value="Peternakan">Peternakan</option>
                                    <option value="Perikanan">Perikanan</option>
                                    <option value="Konservasi sumber daya alam">Konservasi sumber daya alam</option>
                                </select>
                            </div>
                            <div class="form-group mb-3">
                                <label for="fakultas"><i class="fa-solid fa-building-columns me-1"></i> Fakultas:</label>
                                <select name="fakultas" class="form-control" required>
                                    <option value="">Pilih Fakultas</option>
                                    <option value="Ilmu dan Teknologi Hayati">Ilmu dan Teknologi Hayati</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="telepon"><i class="fa-solid fa-phone me-1"></i> Telepon:</label>
                                <input type="text" name="telepon" class="form-control" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="email"><i class="fa-solid fa-envelope me-1"></i> Email:</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="password"><i class="fa-solid fa-lock me-1"></i> Password:</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="aktif"><i class="fa-solid fa-toggle-on me-1"></i> Status Asisten:</label>
                                <select name="aktif" class="form-control" required>
                                    <option value="1" {{ old('aktif', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                                    <option value="0" {{ old('aktif') == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col text-center">
                            <button type="submit" class="btn btn-primary px-4">Simpan</button>
                            <a href="{{ route('data_asistens.index') }}" class="btn btn-secondary ms-2">Batal</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

{{-- Pastikan seluruh akses Auth::user() atau auth()->user() di file ini dan layout dibungkus dengan auth()->check() untuk mencegah error jika user belum login. --}}
