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
        <h1>Edit Profil Asisten</h1>
        <form action="{{ route('asistens_profil.update', $asisten->id) }}" method="POST">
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
                <label for="alamat">Alamat:</label>
                <input type="text" name="alamat" class="form-control" value="{{ $asisten->alamat ?? '' }}" required>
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
            <br>
            <button type="submit" class="btn" style="background-color: #4fc3f7; color: #fff;">Simpan</button>
            <a href="{{ route('profil.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection
