@extends('index')

@section('title_head', 'Edit Peminjaman')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">

        <div class="card shadow">
            <div class="card-header bg-warning text-white text-center">
                <h4 class="mb-0">Edit Data Peminjaman</h4>
            </div>

            <div class="card-body">
                <a href="/pinjam" class="btn btn-secondary mb-3">Kembali</a>

                <form action="/pinjam/editaksi" method="post">
                    {{ csrf_field() }}

                    <div class="mb-3">
                        <label class="form-label">ID Pinjam</label>
                        <input type="text"
                               name="id_pinjam"
                               class="form-control"
                               value="{{ $pinjam->id_pinjam }}"
                               readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Siswa</label>
                        <select name="id_siswa" class="form-select" required>
                            @foreach($siswa as $s)
                                <option value="{{ $s->id_siswa }}"
                                    {{ $pinjam->id_siswa == $s->id_siswa ? 'selected' : '' }}>
                                    {{ $s->nis }} - {{ $s->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Petugas</label>
                        <select name="id_petugas" class="form-select" required>
                            @foreach($petugas as $p)
                                <option value="{{ $p->id_petugas }}"
                                    {{ $pinjam->id_petugas == $p->id_petugas ? 'selected' : '' }}>
                                    {{ $p->nama_petugas}}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Waktu Pinjam</label>
                        <input type="datetime-local"
                               name="waktu_pinjam"
                               class="form-control"
                               value="{{ \Carbon\Carbon::parse($pinjam->waktu_pinjam)->format('Y-m-d\TH:i') }}"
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

                                           {{ in_array(
                                                $b->id_buku,
                                                $pinjam->relasi_pinjamdetail->pluck('id_buku')->toArray()
                                           ) ? 'checked' : '' }}

                                           {{ $b->stok <= 0
                                              && !in_array(
                                                    $b->id_buku,
                                                    $pinjam->relasi_pinjamdetail->pluck('id_buku')->toArray()
                                                 )
                                              ? 'disabled' : '' }}
                                    >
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
                            Ubah Data
                        </button>
                        <button type="reset" class="btn btn-warning">
                            Reset
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>

@endsection
