<!-- resources/views/data_dosens/create.blade.php -->

@extends('layouts.dashboard')

@section('content')
    <div class="container mt-4">
        <div class="card shadow border-0" style="background: linear-gradient(135deg, #e3f2fd 60%, #4fc3f7 100%); border-left: 8px solid #1976d2;">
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
                <h1 class="mb-4" style="color:#1976d2;">Tambah Data Laboratorium</h1>

                <form action="{{ route('data_laboratorium.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="nama">Nama:</label>
                        <input type="text" name="nama" class="form-control" required value="{{ old('nama') }}">
                    </div>
                    <div class="form-group">
                        <label for="kapasitas">Kapasitas (maksimal 15):</label>
                        <input type="number" name="kapasitas" class="form-control" required max="15" min="1" value="{{ old('kapasitas') }}">
                    </div>
                    <br></br>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ url('/laboratorium') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
@endsection
