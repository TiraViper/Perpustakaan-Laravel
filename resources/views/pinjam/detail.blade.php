@extends('index')

@section('title_head', 'Peminjaman')

@section('content')

<div class="card shadow border-0">
    <div class="card-header text-center text-light">
        <h4 class="mb-0">Detail Data Peminjaman</h4>
    </div>

    <div class="card-body">

        <a href="/pinjam" class="btn btn-secondary mb-3 fw-bold">
            ← Kembali
        </a>

        {{-- DATA UTAMA PINJAM --}}
        <table class="table table-bordered mb-4">
            <tr>
                <th style="width: 30%">ID Pinjam</th>
                <td>{{ $pinjam->id_pinjam }}</td>
            </tr>
            <tr>
                <th>Nama Siswa</th>
                <td>{{ $pinjam->relasi_siswa->nama ?? '-' }}</td>
            </tr>
            <tr>
                <th>Petugas</th>
                <td>{{ $pinjam->relasi_petugas->nama ?? '-' }}</td>
            </tr>
            <tr>
                <th>Waktu Pinjam</th>
                <td>{{ $pinjam->waktu_pinjam }}</td>
            </tr>
        </table>

        {{-- DETAIL BUKU --}}
        <h5 class="fw-bold mb-3">Daftar Buku Dipinjam</h5>

        <div class="table-responsive">
            <table class="table table-striped table-hover text-center align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode Buku</th>
                        <th>Judul Buku</th>
                        <th>Tahun</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($detail as $d)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $d->relasi_buku->kode_buku ?? '-' }}</td>
                            <td class="text-start">
                                {{ $d->relasi_buku->judul ?? '-' }}
                            </td>
                            <td>{{ $d->relasi_buku->tahun ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection
