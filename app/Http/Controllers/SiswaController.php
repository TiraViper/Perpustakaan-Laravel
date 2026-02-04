<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SiswaModel;

class SiswaController extends Controller
{
    public function siswatampil()
    {
        $datasiswa = SiswaModel::all();
        return view('siswa.siswatampil', ['siswa' => $datasiswa]);
    }

    public function tambah()
    {
        return view('siswa.tambah');
    }

    public function tambahaksi(Request $minta)
    {
        SiswaModel::create([
            'nis' => $minta->nis,
            'nama' => $minta->nama,
            'kelas' => $minta->kelas,
            'alamat' => $minta->alamat,
            'no_hp' => $minta->no_hp
        ]);

        return redirect('/siswa');
    }

    public function edit($id_siswa)
    {
        $datasiswa = SiswaModel::find($id_siswa);
        return view('siswa.edit', ['siswa' => $datasiswa]);
    }

    public function editaksi(Request $ambil)
    {
        SiswaModel::where('id_siswa', $ambil->id_siswa)->update([
            'nis' => $ambil->nis,
            'nama' => $ambil->nama,
            'kelas' => $ambil->kelas,
            'alamat' => $ambil->alamat,
            'no_hp' => $ambil->no_hp
        ]);

        return redirect('/siswa');
    }

    public function hapus($id_siswa)
    {
        SiswaModel::where('id_siswa', $id_siswa)->delete();
        return redirect('/siswa');
    }
}
