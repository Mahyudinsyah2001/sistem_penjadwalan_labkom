@extends('layouts.dashboard')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-8">
            <h2>Edit Profil Asisten</h2>
            <div class="card">
                @if(session('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('success') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="card-header">
                    <h3>{{ $asisten->user->name }}</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('profil.profilUpdate', $asisten->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="name">Nama:</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ $asisten->user->name }}">
                        </div>
                        <div class="form-group">
                            <label for="nim">nim:</label>
                            <input type="text" class="form-control" id="nim" name="nim" value="{{ $asisten->nim }}">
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
                            <input type="text" class="form-control" id="telepon" name="telepon" value="{{ $asisten->telepon }}">
                        </div>
                        <div class="form-group">
                            <label for="email">Email:</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ $asisten->user->email }}">
                        </div>
                        <div class="form-group">
                            <label for="password">Password (Biarkan kosong jika tidak ingin mengubah):</label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        <br>
                        <button type="submit" class="btn" style="background-color: #4fc3f7; color: #fff;">Simpan</button>
                        <a href="{{ route('profil.index') }}" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
