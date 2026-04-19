@extends('layouts.dashboard')

@section('content')
    <div class="container mt-4">
        <div class="card shadow border-0"
            style="background: linear-gradient(135deg, #e3f2fd 60%, #4fc3f7 100%); border-left: 8px solid #1976d2; max-width: 900px; margin: 0 auto;">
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
                <h1 class="mb-4" style="color:#1976d2;">Tambah Jadwal</h1>
                <form action="{{ route('data_jadwal.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <select name="hari" class="form-control mb-3" required>
                                <option value="">Pilih Hari</option>
                                @foreach (["Senin", "Selasa", "Rabu", "Kamis", "Jumat"] as $hari)
                                    <option value="{{ $hari }}" {{ old('hari') == $hari ? 'selected' : '' }}>{{ $hari }}
                                    </option>
                                @endforeach
                            </select>
                            <select name="jam" class="form-control mb-3" required>
                                <option value="">Pilih Jam</option>
                                @foreach (["07:00-08:40", "08:45-10:25", "10:30-12:00", "13:30-14:40", "14:45-16:25"] as $jam)
                                    <option value="{{ $jam }}" {{ old('jam') == $jam ? 'selected' : '' }}>{{ $jam }}
                                    </option>
                                @endforeach
                            </select>
                            <select name="laboratorium_id" class="form-control mb-3" required>
                                <option value="">Pilih Laboratorium</option>
                                @foreach ($laboratoriums as $laboratorium)
                                    <option value="{{ $laboratorium->id }}" {{ old('laboratorium_id') == $laboratorium->id ? 'selected' : '' }}>{{ $laboratorium->nama }}</option>
                                @endforeach
                            </select>
                            <input type="text" name="penggunaan" class="form-control mb-3" value="{{ old('penggunaan') }}" required placeholder="Penggunaan/Mata Kuliah">
                            <input type="date" name="tanggal_mulai" class="form-control mb-3" value="{{ old('tanggal_mulai') }}" required>
                        </div>
                        <div class="col-md-6">
                            <input type="date" name="tanggal_selesai" class="form-control mb-3" value="{{ old('tanggal_selesai') }}" required>
                            <select name="asisten_id" class="form-control mb-3" required>
                                <option value="">Pilih Asisten</option>
                                @if(auth()->user()?->roles === 'asisten' && isset(auth()->user()->asisten))
                                    <option value="{{ auth()->user()->asisten->id }}" selected>{{ auth()->user()->asisten->nama }} (Aktif)</option>
                                @else
                                    @foreach ($asistens as $asisten)
                                        @if(isset($asisten->id) && isset($asisten->nama))
                                            @if($asisten->aktif)
                                                <option value="{{ $asisten->id }}" {{ old('asisten_id') == $asisten->id ? 'selected' : '' }}>{{ $asisten->nama }} (Aktif)</option>
                                            @else
                                                <option value="{{ $asisten->id }}" disabled style="color: #aaa;">{{ $asisten->nama }} (Tidak Aktif)</option>
                                            @endif
                                        @endif
                                    @endforeach
                                @endif
                            </select>
                            <input type="text" name="fakultas" class="form-control mb-3" value="{{ old('fakultas', 'Fakultas Ilmu dan Teknologi Hayati') }}" required placeholder="Fakultas">
                            <select name="prodi" class="form-control mb-3" required>
                                <option value="">Pilih Prodi</option>
                                <option value="Bioteknologi" {{ old('prodi') == 'Bioteknologi' ? 'selected' : '' }}>Bioteknologi
                                </option>
                                <option value="Peternakan" {{ old('prodi') == 'Peternakan' ? 'selected' : '' }}>Peternakan
                                </option>
                                <option value="Perikanan" {{ old('prodi') == 'Perikanan' ? 'selected' : '' }}>Perikanan
                                </option>
                                <option value="Konservasi Sumber Daya alam" {{ old('prodi') == 'Konservasi Sumber Daya alam' ? 'selected' : '' }}>Konservasi Sumber Daya alam
                                </option>
                            </select>
                            <select name="tahun_akademik_id" class="form-control mb-3" required>
                                <option value="">Pilih Tahun Akademik</option>
                                @foreach ($tahun_akademiks as $tahun_akademik)
                                    <option value="{{ $tahun_akademik->id }}" {{ old('tahun_akademik_id') == $tahun_akademik->id ? 'selected' : '' }}>{{ $tahun_akademik->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col text-center">
                            <button type="submit" class="btn btn-primary px-4">Simpan</button>
                            <a href="{{ url('/jadwal') }}" class="btn btn-secondary ms-2">Batal</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
