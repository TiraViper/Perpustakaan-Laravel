@extends('index')

@section('title_head', 'Edit Siswa')

@section('content')

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">

                <div class="card shadow">
                    <div class="card-header bg-warning text-white text-center">
                        <h4 class="mb-0">Edit Data Siswa</h4>
                    </div>

                    <div class="card-body">
                        <a href="/siswa" class="btn btn-secondary mb-3">kembali</a>

                        <form action="/siswa/editaksi" method="post">
                            {{ csrf_field() }}

                            <div class="mb-3">
                                <label class="form-label">ID</label>
                                <input type="text" name="id_siswa" class="form-control" value="{{ $siswa->id_siswa }}" readonly>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">NIS</label>
                                <input type="text" name="nis" class="form-control" value="{{ $siswa->nis }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nama</label>
                                <input type="text" name="nama" class="form-control" value="{{ $siswa->nama }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Kelas</label>
                                <input type="text" name="kelas" class="form-control" value="{{ $siswa->kelas }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <textarea name="alamat" rows="3" class="form-control" required>{{ $siswa->alamat }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">No. HP</label>
                                <input type="number" name="no_hp" class="form-control" value="{{ $siswa->no_hp }}" required>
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
