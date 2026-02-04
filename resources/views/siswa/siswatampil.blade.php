@extends('index')

@section('title_head', 'Siswa')

@section('content')

<div class="card shadow border-0">
    <div class="card-header text-light text-center">
        <h4 class="mb-0">Data Siswa</h4>
    </div>

    <div class="card-body">

        <a href="/siswa/tambah" class="btn btn-success mb-3">
            + Tambah Siswa Baru
        </a>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>ID</th>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th style="width: 25%">Alamat</th>
                        <th>No. HP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($siswa as $s)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $s->id_siswa }}</td>
                        <td>{{ $s->nis }}</td>
                        <td>{{ $s->nama }}</td>
                        <td>{{ $s->kelas }}</td>
                        <td>{{ $s->alamat }}</td>
                        <td>{{ $s->no_hp }}</td>
                        <td>
                            <a href="/siswa/edit/{{ $s->id_siswa }}" class="btn btn-warning btn-sm text-white fw-bold">Edit</a>
                            <a href="/siswa/hapus/{{ $s->id_siswa }}" class="btn btn-danger btn-sm text-white fw-bold"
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
