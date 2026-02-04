@extends('index')

@section('title_head', 'Edit Penerbit')

@section('content')

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">

                <div class="card shadow">

                    <div class="card-header bg-warning text-white text-center">
                        <h4 class="mb-0">Edit Data Penerbit</h4>
                    </div>

                    <div class="card-body">

                        <a href="/penerbit" class="btn btn-secondary mb-3">
                            Kembali
                        </a>

                        <form action="/penerbit/editaksi" method="post">
                            {{ csrf_field() }}

                            <div class="mb-3">
                                <label class="form-label">ID</label>
                                <input type="text" name="id_penerbit" class="form-control"
                                    value="{{ $penerbit->id_penerbit }}" readonly>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nama Penerbit</label>
                                <input type="text" name="nama_penerbit" class="form-control"
                                    value="{{ $penerbit->nama_penerbit }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Kota</label>
                                <input type="text" name="kota" class="form-control"
                                    value="{{ $penerbit->kota }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">ISBN</label>
                                <input type="text" name="isbn" class="form-control"
                                    value="{{ $penerbit->isbn }}" required>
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
