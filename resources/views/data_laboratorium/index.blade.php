@extends('layouts.dashboard')

@section('content')
    <div class="container mt-4">
        <h1>Daftar Data Laboratorium</h1>
        <!-- Fitur Export dan Tambah -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <!-- Tombol Export PDF dihapus -->
            </div>
            <a href="{{ route('data_laboratorium.create') }}" class="btn mb-3" style="background-color: #4fc3f7; color: white;">
                Tambah Data Laboratorium
            </a>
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
                    <th scope="col">Kapasitas</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($laboratorium as $lab)
                    <tr>
                        <td><a href="#" class="text-decoration-underline">{{ $lab->nama }}</a></td>
                        <td>{{ $lab->kapasitas }}</td>
                        <td>
                            <!-- Tombol Edit: Biru -->
                            <a href="{{ route('data_laboratorium.edit', $lab->id) }}" class="btn btn-primary btn-sm" style="background:#1976d2; border:none;">Edit</a>

                            <!-- Tombol Hapus: Kuning -->
                            <button class="btn btn-warning btn-sm" style="background:#ffc107; border:none; color:#333;" data-toggle="modal" data-target="#confirmDeleteModal" data-id="{{ $lab->id }}">
                                Hapus
                            </button>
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
                        <!-- Tombol Hapus Modal: Kuning -->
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
            var action = "{{ route('data_laboratorium.destroy', '') }}/" + id;
            var modal = $(this)
            modal.find('#deleteForm').attr('action', action)
        })
    </script>
@endsection
