@extends('index')

@section('title_head', 'Penulis')

@section('content')

<div class="card shadow">
    <div class="card-header text-center">
        <h4 class="mb-0">Data Penulis</h4>
    </div>

    <div class="card-body">

        <a href="/penulis/tambah" class="btn btn-success mb-3">
            + Tambah Penulis Baru
        </a>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle text-center">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ID Penulis</th>
                        <th>Nama Penulis</th>
                        <th>No HP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($penulis as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->id_penulis }}</td>
                        <td>{{ $p->nama_penulis }}</td>
                        <td>{{ $p->hp_penulis }}</td>
                        <td>
                            <a href="/penulis/edit/{{ $p->id_penulis }}" class="btn btn-warning btn-sm text-white fw-bold">Edit</a>
                            <a href="/penulis/hapus/{{ $p->id_penulis }}" class="btn btn-danger btn-sm text-white fw-bold"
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
