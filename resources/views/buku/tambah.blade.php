@extends('index')

@section('title_head', 'Buku')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">

        <div class="card shadow border-0">

            <div class="card-header bg-primary text-white text-center">
                <h4 class="mb-0">Tambah Data Buku</h4>
            </div>

            <div class="card-body">

                <a href="/buku" class="btn btn-secondary mb-3 fw-bold">
                    Kembali
                </a>

                <form action="/buku/tambahaksi" method="post">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Kode Buku</label>
                        <input type="text"
                               name="kode_buku"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Judul Buku</label>
                        <input type="text"
                               name="judul"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tahun Terbit</label>
                        <input type="number"
                               name="tahun"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number"
                               name="stok"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Penulis</label>
                        <select name="id_penulis" class="form-select" required>
                            <option value="">-- Pilih Penulis --</option>
                            @foreach($penulis as $p)
                                <option value="{{ $p->id_penulis }}">
                                    {{ $p->nama_penulis }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Penerbit</label>
                        <select name="id_penerbit" class="form-select" required>
                            <option value="">-- Pilih Penerbit --</option>
                            @foreach($penerbit as $p)
                                <option value="{{ $p->id_penerbit }}">
                                    {{ $p->nama_penerbit }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success fw-bold">
                            Simpan Data
                        </button>
                        <button type="reset" class="btn btn-warning fw-bold">
                            Reset
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>
@endsection
