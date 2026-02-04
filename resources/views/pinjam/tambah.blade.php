@extends('index')

@section('title_head', 'Tambah Peminjaman')

@section('content')

<div class="card shadow border-0">
    <div class="card-header text-light text-center">
        <h4 class="mb-0">Tambah Data Peminjaman</h4>
    </div>

    <div class="card-body">

        <a href="/pinjam" class="btn btn-secondary mb-3">
            Kembali
        </a>

        <form action="/pinjam/tambahaksi" method="post">
            {{ csrf_field() }}

            <div class="mb-3">
                <label class="form-label">Siswa</label>
                <select name="id_siswa" class="form-select" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($siswa as $s)
                        <option value="{{ $s->id_siswa }}">
                            {{ $s->nis }} - {{ $s->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Petugas</label>
                <select name="id_petugas" class="form-select" required>
                    <option value="">-- Pilih Petugas --</option>
                    @foreach($petugas as $p)
                        <option value="{{ $p->id_petugas }}">
                            {{ $p->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Waktu Pinjam</label>
                <input type="datetime-local"
                       name="waktu_pinjam"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Buku</label>
                <div class="border rounded p-3">
                    @foreach($buku as $b)
                        <div class="form-check text-start">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="id_buku[]"
                                   value="{{ $b->id_buku }}"
                                   {{ $b->stok <= 0 ? 'disabled' : '' }}>
                            <label class="form-check-label">
                                {{ $b->judul }}
                                <span class="text-muted">
                                    (Stok: {{ $b->stok }})
                                </span>
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    Simpan
                </button>
                <button type="reset" class="btn btn-warning">
                    Reset
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
