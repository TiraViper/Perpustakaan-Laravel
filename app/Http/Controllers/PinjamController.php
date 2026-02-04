<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PinjamModel;
use App\Models\PinjamdetailModel;
use App\Models\BukuModel;
use App\Models\SiswaModel;
use App\Models\PetugasModel;

class PinjamController extends Controller
{
    public function pinjamtampil()
    {
        $pinjam = PinjamModel::with([
            'relasi_siswa',
            'relasi_petugas',
            'relasi_pinjamdetail.relasi_buku'
        ])->get();

        return view('pinjam.pinjamtampil', compact('pinjam'));
    }

    public function tambah()
    {
        $siswa   = SiswaModel::all();
        $petugas = PetugasModel::all();
        $buku    = BukuModel::all();

        return view('pinjam.tambah', compact('siswa', 'petugas', 'buku'));
    }

    public function tambahaksi(Request $request)
    {
        $pinjam = PinjamModel::create([
            'id_siswa'   => $request->id_siswa,
            'id_petugas' => $request->id_petugas,
            'waktu_pinjam' => $request->waktu_pinjam
        ]);

        foreach ($request->id_buku as $id_buku) {
            PinjamdetailModel::create([
                'id_pinjam' => $pinjam->id_pinjam,
                'id_buku'   => $id_buku
            ]);
        }

        return redirect('/pinjam')->with('success', 'Data pinjam berhasil ditambahkan');
    }

    public function edit($id_pinjam)
    {
        $pinjam = PinjamModel::with([
            'relasi_siswa',
            'relasi_petugas',
            'relasi_pinjamdetail.relasi_buku'
        ])->findOrFail($id_pinjam);

        $siswa   = SiswaModel::all();
        $petugas = PetugasModel::all();
        $buku    = BukuModel::all();

        return view('pinjam.edit', compact('pinjam', 'siswa', 'petugas', 'buku'));
    }



    public function hapus($id_pinjam)
    {
        $pinjam = PinjamModel::findOrFail($id_pinjam);

        // hapus detail dulu
        $pinjam->relasi_pinjamdetail()->delete();

        // hapus pinjam
        $pinjam->delete();

        return redirect('/pinjam')->with('success', 'Data pinjam berhasil dihapus');
    }
}
