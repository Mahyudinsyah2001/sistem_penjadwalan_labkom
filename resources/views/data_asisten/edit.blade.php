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
        <form action="{{ route('data_asistens.update', $asisten->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="nama">Nama:</label>
                <input type="text" name="nama" class="form-control" value="{{ $asisten->nama }}" required>
            </div>
            <div class="form-group">
                <label for="nim">nim:</label>
                <input type="text" name="nim" class="form-control" value="{{ $asisten->nim }}" required>
            </div>
            <div class="form-group">
                <label for="prodi">Prodi:</label>
                <select name="prodi" class="form-control" required>
                    <option value="">Pilih Prodi</option>
                    <option value="Bioteknologi" {{ $asisten->prodi == 'Bioteknologi' ? 'selected' : '' }}>Bioteknologi</option>
                    <option value="Peternakan" {{ $asisten->prodi == 'Peternakan' ? 'selected' : '' }}>Peternakan</option>
                    <option value="Perikanan" {{ $asisten->prodi == 'Perikanan' ? 'selected' : '' }}>Perikanan</option>
                    <option value="Konservasi sumber daya alam" {{ $asisten->prodi == 'Konservasi sumber daya alam' ? 'selected' : '' }}>Konservasi sumber daya alam</option>
                </select>
            </div>
            <div class="form-group">
                <label for="fakultas">Fakultas:</label>
                <select name="fakultas" class="form-control" required>
                    <option value="">Pilih Fakultas</option>
                    <option value="Ilmu dan Teknologi Hayati" {{ $asisten->fakultas == 'Ilmu dan Teknologi Hayati' ? 'selected' : '' }}>Ilmu dan Teknologi Hayati</option>
                </select>
            </div>
            <div class="form-group">
                <label for="telepon">Telepon:</label>
                <input type="text" name="telepon" class="form-control" value="{{ $asisten->telepon }}" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" name="email" class="form-control" value="{{ $asisten->user->email }}" required>
            </div>
            <div class="form-group">
                <label for="password">Password (Biarkan kosong jika tidak ingin mengubah):</label>
                <input type="password" name="password" class="form-control">
            </div>
            <div class="form-group">
                <label for="aktif">Status Asisten:</label>
                <select name="aktif" class="form-control" required>
                    <option value="1" {{ $asisten->aktif ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ !$asisten->aktif ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>
            <br>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('data_asistens.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection
