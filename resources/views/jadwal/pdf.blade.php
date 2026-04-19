<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Jadwal Laboratorium</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
        th { background: #e8f5e9; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Jadwal Laboratorium</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Hari</th>
                <th>Jam</th>
                <th>Laboratorium</th>
                <th>Asisten</th>
                <th>Fakultas</th>
                <th>Prodi</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jadwals as $no => $jadwal)
            <tr>
                <td>{{ $no+1 }}</td>
                <td>{{ $jadwal->hari }}</td>
                <td>{{ $jadwal->jam }}</td>
                <td>{{ $jadwal->laboratorium->nama ?? '-' }}</td>
                <td>{{ $jadwal->asisten->nama ?? '-' }}</td>
                <td>{{ $jadwal->fakultas ?? '-' }}</td>
                <td>{{ $jadwal->prodi }}</td>
                <td>{{ $jadwal->tanggal_mulai }}</td>
                <td>{{ $jadwal->tanggal_selesai }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
