@extends('index')

@section('title_head', 'Buku')

@section('content')

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">

                <div class="card shadow">

                    <div class="card-header bg-warning text-white text-center">
                        <h4 class="mb-0">Edit Data Buku</h4>
                    </div>

                    <div class="card-body">

                        <a href="/buku" class="btn btn-secondary mb-3">
                            Kembali
                        </a>

                        <form action="/buku/editaksi" method="post">
                            {{ csrf_field() }}

                            <div class="mb-3">
                                <label class="form-label">ID Buku</label>
                                <input type="text" name="id_buku" class="form-control"
                                    value="{{ $buku->id_buku }}" readonly>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Kode Buku</label>
                                <input type="text" name="kode_buku" class="form-control"
                                    value="{{ $buku->kode_buku }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Judul</label>
                                <input type="text" name="judul" class="form-control"
                                    value="{{ $buku->judul }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tahun</label>
                                <input type="number" name="tahun" class="form-control"
                                    value="{{ $buku->tahun }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Stok</label>
                                <input type="number" name="stok" class="form-control"
                                    value="{{ $buku->stok }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Penulis</label>
                                <select name="id_penulis" class="form-control" required>
                                    @foreach($penulis as $p)
                                        <option value="{{ $p->id_penulis }}"
                                            {{ $buku->id_penulis == $p->id_penulis ? 'selected' : '' }}>
                                            {{ $p->id_penulis }} - {{ $p->nama_penulis }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Penerbit</label>
                                <select name="id_penerbit" class="form-control" required>
                                    @foreach($penerbit as $p)
                                        <option value="{{ $p->id_penerbit }}"
                                            {{ $buku->id_penerbit == $p->id_penerbit ? 'selected' : '' }}>
                                            {{ $p->id_penerbit }} - {{ $p->nama_penerbit }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-success">Ubah Data</button>
                                <button type="reset" class="btn btn-warning">Reset</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
