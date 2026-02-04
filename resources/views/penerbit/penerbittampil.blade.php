@extends('index')

@section('title_head', 'Penerbit')

@section('content')

<div class="card shadow">
    <div class="card-header text-center">
        <h4 class="mb-0">Data Penerbit</h4>
    </div>

    <div class="card-body">

        <a href="/penerbit/tambah" class="btn btn-success mb-3">
            + Tambah Penerbit Baru
        </a>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle text-center">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ID Penerbit</th>
                        <th>Nama Penerbit</th>
                        <th>Kota</th>
                        <th>ISBN</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($penerbit as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->id_penerbit }}</td>
                        <td>{{ $p->nama_penerbit }}</td>
                        <td>{{ $p->kota }}</td>
                        <td>{{ $p->isbn }}</td>
                        <td>
                            <a href="/penerbit/edit/{{ $p->id_penerbit }}" class="btn btn-warning btn-sm text-white fw-bold">Edit</a>
                            <a href="/penerbit/hapus/{{ $p->id_penerbit }}" class="btn btn-danger btn-sm text-white fw-bold"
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
