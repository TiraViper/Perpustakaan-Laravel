@extends('index')

@section('title_head', 'Tambah Penulis')

@section('content')

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">

                <div class="card shadow">

                    <div class="card-header bg-primary text-white text-center">
                        <h4 class="mb-0">Tambah Data Penulis</h4>
                    </div>

                    <div class="card-body">

                        <a href="/penulis" class="btn btn-secondary mb-3">
                            ← Kembali
                        </a>

                        <form action="/penulis/tambahaksi" method="post">
                            {{ csrf_field() }}

                            <div class="mb-3">
                                <label class="form-label">Nama Penulis</label>
                                <input type="text" name="nama_penulis" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">No. HP</label>
                                <input type="number" name="hp_penulis" class="form-control" required>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-success">Simpan Data</button>
                                <button type="reset" class="btn btn-warning">Reset</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
