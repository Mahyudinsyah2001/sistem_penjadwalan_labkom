<!-- resources/views/data_dosens/create.blade.php -->

@extends('layouts.dashboard')

@section('content')
    <div class="container mt-4">
        <div class="card shadow border-0" style="background: linear-gradient(135deg, #fffde7 60%, #ffd600 100%); border-left: 8px solid #ffd600;">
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
                <h1 style="color:#ffd600;" class="mb-4">Tambah Tahun Akademik</h1>

                <form action="{{ route('tahun_akademik.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="nama">Tahun:</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="form-group mt-2">
                        <label><input type="checkbox" name="is_aktif" value="1"> Jadikan Semester Aktif</label>
                    </div>
                    <br></br>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ url('/tahun_akademik') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
@endsection
