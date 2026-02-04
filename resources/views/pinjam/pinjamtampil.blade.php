@extends('index')

@section('title_head', 'Peminjaman')

@section('content')

<div class="card shadow border-0">
    <div class="card-header text-light text-center">
        <h4 class="mb-0">Data Peminjaman Buku</h4>
    </div>

    <div class="card-body">

        <a href="/pinjam/tambah" class="btn btn-success mb-3">
            + Tambah Pinjam
        </a>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>ID Pinjam</th>
                        <th>Nama Siswa</th>
                        <th>Petugas</th>
                        <th>Waktu Pinjam</th>
                        <th>Buku Dipinjam</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pinjam as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->id_pinjam }}</td>

                        <td>{{ optional($p->relasi_siswa)->nama ?? '-' }}</td>

                        <td>{{ optional($p->relasi_petugas)->nama_petugas ?? '-' }}</td>

                        <td>{{ $p->waktu_pinjam }}</td>

                        <td class="text-start">
                            <ul class="mb-0">
                                @foreach($p->relasi_pinjamdetail as $detail)
                                    <li>{{ optional($detail->relasi_buku)->judul ?? '-' }}</li>
                                @endforeach
                            </ul>
                        </td>

                        <td>
                            <a href="/pinjam/edit/{{ $p->id_pinjam }}"
                               class="btn btn-info btn-sm text-white fw-bold">
                                Edit
                            </a>

                            <a href="/pinjam/hapus/{{ $p->id_pinjam }}"
                               class="btn btn-danger btn-sm text-white fw-bold"
                               onclick="return confirm('Yakin ingin menghapus data pinjam ini?')">
                                Hapus
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">Data pinjam belum ada</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection
