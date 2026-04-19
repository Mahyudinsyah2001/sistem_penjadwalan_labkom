<!-- resources/views/data_dosens/edit.blade.php -->

@extends('layouts.dashboard')

@section('content')
    <div class="container mt-4">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div><br />
        @endif
        <h1>Edit Data Asisten</h1>

        <form action="{{ route('data_dosens.update', $dosen->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="nama">Nama:</label>
                <input type="text" name="nama" class="form-control" value="{{ $dosen->nama }}" required>
            </div>
            <div class="form-group">
                <label for="nidn">NIDN:</label>
                <input type="text" name="nidn" class="form-control" value="{{ $dosen->nidn }}" required>
            </div>
            <div class="form-group">
                <label for="prodi">Prodi:</label>
                <select name="prodi" class="form-control" required>
                    <option value="">Pilih Prodi</option>
                    <option value="Bioteknologi" {{ $dosen->prodi == 'Bioteknologi' ? 'selected' : '' }}>Bioteknologi</option>
                    <option value="Peternakan" {{ $dosen->prodi == 'Peternakan' ? 'selected' : '' }}>Peternakan</option>
                    <option value="Perikanan" {{ $dosen->prodi == 'Perikanan' ? 'selected' : '' }}>Perikanan</option>
                    <option value="Konservasi sumber daya alam" {{ $dosen->prodi == 'Konservasi sumber daya alam' ? 'selected' : '' }}>Konservasi sumber daya alam</option>
                </select>
            </div>
            <div class="form-group">
                <label for="fakultas">Fakultas:</label>
                <select name="fakultas" class="form-control" required>
                    <option value="">Pilih Fakultas</option>
                    <option value="Fakultas Ekonomi Bisnis" {{ $dosen->fakultas == 'Ilmu dan Teknologi Hayati' ? 'selected' : '' }}>Ilmu dan Teknologi Hayati</option>
                </select>
            </div>
            <div class="form-group">
                <label for="telepon">Telepon:</label>
                <input type="text" name="telepon" class="form-control" value="{{ $dosen->telepon }}" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" name="email" class="form-control" value="{{ $dosen->user->email }}" required>
            </div>
            <div class="form-group">
                <label for="password">Password (Biarkan kosong jika tidak ingin mengubah):</label>
                <input type="password" name="password" class="form-control">
            </div>
            <br></br>
            <button type="submit" class="btn" style="background-color: #4fc3f7; color: #fff;">Simpan</button>
            <a href="{{ url('/dosen') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection
