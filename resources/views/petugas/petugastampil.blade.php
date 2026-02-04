@extends('index')

@section('title_head', 'Petugas')

@section('content')

<div class="card shadow">
    <div class="card-header text-center">
        <h4 class="mb-0">Data Petugas</h4>
    </div>

    <div class="card-body">

        <a href="/petugas/tambah" class="btn btn-success mb-3">
            + Tambah Petugas Baru
        </a>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle text-center">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ID Petugas</th>
                        <th>NIP</th>
                        <th>Nama Petugas</th>
                        <th>No HP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($petugas as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->id_petugas }}</td>
                        <td>{{ $p->nip }}</td>
                        <td>{{ $p->nama_petugas }}</td>
                        <td>{{ $p->hp_petugas }}</td>
                        <td>
                            <a href="/petugas/edit/{{ $p->id_petugas }}" class="btn btn-warning btn-sm text-white fw-bold">Edit</a>
                            <a href="/petugas/hapus/{{ $p->id_petugas }}" class="btn btn-danger btn-sm text-white fw-bold"
                               onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
