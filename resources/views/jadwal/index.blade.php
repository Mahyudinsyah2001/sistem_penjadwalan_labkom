@extends('layouts.dashboard')

@section('content')
<div class="container mt-4">
    <h1>Daftar Jadwal</h1>

    {{-- Tombol Tambah untuk Admin --}}
    <a href="{{ route('data_jadwal.create') }}" class="btn mb-3" style="background-color: #43b26c; color: white;">
        Tambah Jadwal
    </a>

    {{-- Tombol Cetak PDF untuk Admin --}}
    @if(auth()->user()?->roles === 'admin')
        <a href="{{ route('hasil.pdf', ['tahun_akademik_id' => request('tahun_akademik_id'), 'prodi' => request('prodi')]) }}" class="btn btn-danger float-end">
            Cetak PDF
        </a>
    @endif

    {{-- Form Filter --}}
    <div class="card shadow border-0 mb-4">
        <div class="card-body">
            <form id="filterForm" action="{{ route('data_jadwal.index') }}" method="GET">
                <div class="row">
                    <div class="col-md-4">
                        <label for="prodi" class="form-label">Pilih berdasarkan Prodi:</label>
                        <select name="prodi" class="form-control" required>
                            <option value="">Pilih Prodi</option>
                            <option value="Bioteknologi" {{ request('prodi') == 'Bioteknologi' ? 'selected' : '' }}>Bioteknologi</option>
                            <option value="Peternakan" {{ request('prodi') == 'Peternakan' ? 'selected' : '' }}>Peternakan</option>
                            <option value="Perikanan" {{ request('prodi') == 'Perikanan' ? 'selected' : '' }}>Perikanan</option>
                            <option value="Konservasi sumber daya alam" {{ request('prodi') == 'Konservasi sumber daya alam' ? 'selected' : '' }}>Konservasi Sumber Daya Alam</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="tahun_akademik_id" class="form-label">Pilih berdasarkan Tahun Akademik:</label>
                        <select class="form-select" name="tahun_akademik_id" id="tahun_akademik_id" onchange="this.form.submit()" required>
                            <option value="">Pilih Tahun Akademik</option>
                            @foreach ($tahun_akademik as $item)
                                <option value="{{ $item->id }}" @selected(request('tahun_akademik_id') == $item->id)>{{ $item->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Notifikasi sukses umum --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Tabel Jadwal --}}
    @if(auth()->user()->roles === 'admin' && (request('tahun_akademik_id') || request('prodi')))
        @php
            $tahun_akademik_id = request('tahun_akademik_id');
            $prodi = request('prodi');
            $jadwal_saya = $jadwal->filter(function($item) use ($tahun_akademik_id, $prodi) {
                $tahunMatch = !$tahun_akademik_id || (isset($item->tahunAkademik) && $item->tahunAkademik->id == $tahun_akademik_id);
                $prodiMatch = !$prodi || $item->prodi === $prodi;
                return $tahunMatch && $prodiMatch;
            });
        @endphp
        <div class="card shadow border-0">
            <div class="card-body">
                <div class="table-responsive" style="overflow-x:auto;">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Hari</th>
                                <th>Jam</th>
                                <th>Laboratorium</th>
                                <th>Asisten</th>
                                <th>Prodi</th>
                                <th>Tahun Akademik</th>
                                <th>Tanggal Mulai</th>
                                <th>Tanggal Selesai</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($jadwal_saya as $schedule)
                                <tr>
                                    <td>{{ $schedule->hari }}</td>
                                    <td>{{ $schedule->jam }}</td>
                                    <td>{{ isset($schedule->laboratorium->nama) ? $schedule->laboratorium->nama : '-' }}</td>
                                    <td>{{ isset($schedule->asisten->nama) ? $schedule->asisten->nama : '-' }}</td>
                                    <td>{{ $schedule->prodi }}</td>
                                    <td>{{ isset($schedule->tahunAkademik->nama) ? $schedule->tahunAkademik->nama : '-' }}</td>
                                    <td>{{ $schedule->tanggal_mulai }}</td>
                                    <td>{{ $schedule->tanggal_selesai }}</td>
                                    <td>
                                        @if(auth()->user()->roles === 'admin')
                                            <a href="{{ route('data_jadwal.edit', $schedule->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                            <form action="{{ route('data_jadwal.destroy', $schedule->id) }}" method="POST" style="display:inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus jadwal ini?')">Hapus</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @elseif(auth()->user()->roles !== 'admin' || request('tahun_akademik_id'))
        @php
            $prodi = request('prodi');
            $tahun_akademik_id = request('tahun_akademik_id');
            $showTable = ($prodi !== null && $prodi !== '') || ($tahun_akademik_id !== null && $tahun_akademik_id !== '');
            $jadwal_saya = request('saya') && auth()->user()?->roles === 'asisten'
                ? $jadwal->filter(function($item) { return isset($item->asisten) && $item->asisten->id == auth()->user()->asisten->id; })
                : $jadwal;
            // Filter jadwal sesuai prodi dan/atau tahun akademik yang dipilih
            if ($showTable) {
                $jadwal_saya = $jadwal_saya->filter(function($item) use ($prodi, $tahun_akademik_id) {
                    $prodiMatch = !$prodi || $item->prodi === $prodi;
                    $tahunMatch = !$tahun_akademik_id || (isset($item->tahunAkademik) && $item->tahunAkademik->id == $tahun_akademik_id);
                    return $prodiMatch && $tahunMatch;
                });
            }
        @endphp
        @if($showTable)
            @if($jadwal_saya->count())
                <div class="card shadow border-0">
                    <div class="card-body">
                        <div class="table-responsive" style="overflow-x:auto;">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Hari</th>
                                        <th>Jam</th>
                                        <th>Laboratorium</th>
                                        <th>Asisten</th>
                                        <th>Prodi</th>
                                        <th>Tahun Akademik</th>
                                        <th>Tanggal Mulai</th>
                                        <th>Tanggal Selesai</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($jadwal_saya as $schedule)
                                        <tr>
                                            <td>{{ $schedule->hari }}</td>
                                            <td>{{ $schedule->jam }}</td>
                                            <td>{{ isset($schedule->laboratorium->nama) ? $schedule->laboratorium->nama : '-' }}</td>
                                            <td>{{ isset($schedule->asisten->nama) ? $schedule->asisten->nama : '-' }}</td>
                                            <td>{{ $schedule->prodi }}</td>
                                            <td>{{ isset($schedule->tahunAkademik->nama) ? $schedule->tahunAkademik->nama : '-' }}</td>
                                            <td>{{ $schedule->tanggal_mulai }}</td>
                                            <td>{{ $schedule->tanggal_selesai }}</td>
                                            <td>
                                                {{-- Tidak ada aksi apapun untuk dashboard asisten --}}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @else
                <p class="text-muted">Tidak ada hasil penjadwalan yang ditemukan.</p>
            @endif
        @endif
        <p class="text-muted">Silakan pilih Tahun Akademik dan Prodi untuk melihat jadwal.</p>
    @endif
</div>
@endsection