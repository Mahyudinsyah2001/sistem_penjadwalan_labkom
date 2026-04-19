@extends('layouts.dashboard')

@section('content')
    <div class="container mt-4">
        <h1>Daftar Data Asisten</h1>
        <!-- Fitur Export dan Tambah -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <!-- Tombol Export PDF dihapus -->
            </div>
            <a href="{{ route('data_asistens.create') }}" class="btn" style="background-color: #b3e5fc; color: #000;">Tambah Data Asisten</a>
        </div>
        @if(session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Nama</th>
                    <th scope="col">NIM</th>
                    <th scope="col">Prodi</th>
                    <th scope="col">Fakultas</th>
                    <th scope="col">Email</th>
                    <th scope="col">Telepon</th>
                    <th scope="col">Status</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($asistens as $asisten)
                    <tr>
                        <td><a href="#" class="text-decoration-underline">{{ $asisten->nama }}</a></td>
                        <td>{{ $asisten->nim }}</td>
                        <td>{{ $asisten->prodi }}</td>
                        <td>{{ $asisten->fakultas }}</td>
                        <td>{{ $asisten->user->email }}</td>
                        <td>{{ $asisten->telepon }}</td>
                        <td>
                            <form action="{{ route('data_asistens.toggleAktif', $asisten->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $asisten->aktif ? 'btn-success' : 'btn-secondary' }}" title="Klik untuk mengubah status">
                                    {{ $asisten->aktif ? 'Aktif' : 'Tidak Aktif' }}
                                </button>
                            </form>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <!-- Tombol Edit: Biru -->
                                <a href="{{ url('/data_asistens/edit/' . $asisten->id) }}" class="btn btn-primary btn-sm" style="background:#1976d2; border:none;">Edit</a>
                                <!-- Tombol Hapus: Kuning -->
                                <button class="btn btn-warning btn-sm" style="background:#ffc107; border:none; color:#333;" data-toggle="modal" data-target="#confirmDeleteModal" data-id="{{ $asisten->id }}">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmDeleteModalLabel">Konfirmasi Hapus</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin ingin menghapus data ini?
                </div>
                <div class="modal-footer">
                    <form id="deleteForm" action="" method="POST" style="display: inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <!-- Tombol Hapus di Modal (Kuning) -->
                        <button type="submit" class="btn btn-warning">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Script -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        $('#confirmDeleteModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget)
            var id = button.data('id')
            var action = "{{ route('data_asistens.destroy', '') }}/" + id;
            var modal = $(this)
            modal.find('#deleteForm').attr('action', action)
        })
    </script>
@endsection
