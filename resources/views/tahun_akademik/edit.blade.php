<!-- resources/views/data_dosens/edit.blade.php -->

@extends('layouts.dashboard')

@section('content')
    <div class="container mt-4">
        <h1>Edit Tahun Akademik</h1>

        @if(session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('tahun_akademik.update', $tahun_akademik->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="nama">Tahun:</label>
                <input type="text" name="nama" class="form-control" value="{{ $tahun_akademik->nama }}" required>
            </div>
            <div class="form-group mt-2">
                <label><input type="checkbox" name="is_aktif" value="1" @if($tahun_akademik->is_aktif) checked @endif> Jadikan Semester Aktif</label>
            </div>
            <br></br>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ url('/tahun_akademik') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection
