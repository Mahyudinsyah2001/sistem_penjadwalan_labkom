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

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        <h1>Edit Jadwal</h1>

        <div class="card shadow border-0">
            <div class="card-body">
                <form action="{{ route('data_jadwal.update', $data_jadwal->id) }}" method="POST">
                    @csrf
                    @method('PUT')
        
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="hari">Hari:</label>
                                <select name="hari" id="hari" class="form-control" required>
                                    <option value="">Pilih Hari</option>
                                    @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $hari)
                                        <option value="{{ $hari }}" {{ $data_jadwal->hari == $hari ? 'selected' : '' }}>{{ $hari }}</option>
                                    @endforeach
                                </select>
                            </div>
                          
                            <div class="form-group mb-3">
                                <label for="jam">Jam:</label>
                                <select name="jam" id="jam" class="form-control" required>
                                    <option value="">Pilih Jam</option>
                                    @foreach(['07:00-08:40', '08:45-10:25', '10:30-12:00', '13:30-14:40', '14:45-16:25'] as $jam)
                                        <option value="{{ $jam }}" {{ $data_jadwal->jam == $jam ? 'selected' : '' }}>{{ $jam }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group mb-3">
                                <label for="laboratorium_id">Laboratorium:</label>
                                <select name="laboratorium_id" class="form-control" required>
                                    <option value="">Pilih Laboratorium</option>
                                    @foreach($laboratoriums as $laboratorium)
                                        <option value="{{ $laboratorium->id }}" {{ $data_jadwal->laboratorium_id == $laboratorium->id ? 'selected' : '' }}>{{ $laboratorium->nama }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group mb-3">
                                <label for="penggunaan">Penggunaan/Mata Kuliah:</label>
                                <input type="text" name="penggunaan" class="form-control" value="{{ $data_jadwal->penggunaan }}" required>
                            </div>

                            <div class="form-group mb-3">
                                <label for="asisten_id">Asisten:</label>
                                <select name="asisten_id" class="form-control" required>
                                    <option value="">Pilih Asisten</option>
                                    @foreach($asistens as $asisten)
                                        <option value="{{ $asisten->id }}" {{ $data_jadwal->asisten_id == $asisten->id ? 'selected' : '' }}>{{ $asisten->nama }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group mb-3">
                                <label for="fakultas">Fakultas:</label>
                                <input type="text" name="fakultas" class="form-control" value="{{ old('fakultas', $data_jadwal->fakultas) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="tanggal_mulai">Tanggal Mulai:</label>
                                <input type="date" name="tanggal_mulai" class="form-control" value="{{ $data_jadwal->tanggal_mulai }}" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="tanggal_selesai">Tanggal Selesai:</label>
                                <input type="date" name="tanggal_selesai" class="form-control" value="{{ $data_jadwal->tanggal_selesai }}" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="prodi">Prodi:</label>
                                <select name="prodi" class="form-control" required>
                                    <option value="">Pilih Prodi</option>
                                    <option value="Bioteknologi" {{ $data_jadwal->prodi == 'Bioteknologi' ? 'selected' : '' }}>Bioteknologi</option>
                                    <option value="Peternakan" {{ $data_jadwal->prodi == 'Peternakan' ? 'selected' : '' }}>Peternakan</option>
                                    <option value="Perikanan" {{ $data_jadwal->prodi == 'Perikanan' ? 'selected' : '' }}>Perikanan</option>
                                    <option value="Konservasi sumber daya alam" {{ $data_jadwal->prodi == 'Konservasi sumber daya alam' ? 'selected' : '' }}>Konservasi sumber daya alam</option>
                                </select>
                            </div>
                            <div class="form-group mb-3">
                                <label for="tahun_akademik_id">Tahun Akademik:</label>
                                <select name="tahun_akademik_id" class="form-control" required>
                                    <option value="">Pilih Tahun Akademik</option>
                                    @foreach($tahun_akademiks as $tahun_akademik)
                                        <option value="{{ $tahun_akademik->id }}" {{ $data_jadwal->tahun_akademik_id == $tahun_akademik->id ? 'selected' : '' }}>{{ $tahun_akademik->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
        
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ url('/jadwal') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
@endsection
