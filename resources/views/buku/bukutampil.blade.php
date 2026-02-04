@extends('index')

@section('title_head', 'Buku')

@section('content')
<div class="card shadow border-0">

    <div class="card-header text-center">
        <h4 class="mb-0">Data Buku</h4>
    </div>

    <div class="card-body">

        <a href="/buku/tambah" class="btn btn-success mb-3 fw-bold">
            + Tambah Buku
        </a>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>ID Buku</th>
                        <th>Kode</th>
                        <th>Judul</th>
                        <th>Tahun</th>
                        <th>Stok</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($buku as $b)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $b->id_buku }}</td>
                            <td>{{ $b->kode_buku }}</td>
                            <td style="width: 25%">{{ $b->judul }}</td>
                            <td>{{ $b->tahun }}</td>
                            <td>{{ $b->stok }}</td>
                            <td style="width: 25%">{{ $b->relasi_penulis->nama_penulis ?? '-' }}</td>
                            <td style="width: 25%">{{ $b->relasi_penerbit->nama_penerbit ?? '-' }}</td>
                            <td>
                                <a href="/buku/edit/{{ $b->id_buku }}"
                                   class="btn btn-warning btn-sm fw-bold text-white">
                                    Edit
                                </a>

                                <a href="/buku/hapus/{{ $b->id_buku }}"
                                   class="btn btn-danger btn-sm fw-bold text-white"
                                   onclick="return confirm('Yakin hapus buku ini?')">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    </div>
</div>
@endsection
