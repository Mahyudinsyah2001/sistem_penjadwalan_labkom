<div class="table-responsive">
    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Hari</th>
                <th>Jam</th>
                <th>Laboratorium</th>
                <th>Asisten</th>
                <th>Prodi</th>
                <th>Mata Kuliah/Penggunaan</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
            </tr>
        </thead>
        <tbody>
            @foreach(\App\Models\DataJadwal::with(['asisten','laboratorium'])->orderBy('hari')->orderBy('jam')->get() as $jadwal)
                <tr>
                    <td>{{ $jadwal->hari }}</td>
                    <td>{{ $jadwal->jam }}</td>
                    <td>{{ $jadwal->laboratorium->nama ?? '-' }}</td>
                    <td>{{ $jadwal->asisten->nama ?? '-' }}</td>
                    <td>{{ $jadwal->prodi }}</td>
                    <td>{{ $jadwal->penggunaan }}</td>
                    <td>{{ $jadwal->tanggal_mulai }}</td>
                    <td>{{ $jadwal->tanggal_selesai }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
