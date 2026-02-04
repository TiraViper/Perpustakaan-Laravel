<?php

namespace App\Http\Controllers;

use App\Models\PetugasModel;
use Illuminate\Http\Request;

class PetugasController extends Controller
{
    public function petugastampil()
    {
        $datapetugas = PetugasModel::all();
        return view('petugas.petugastampil', ['petugas' => $datapetugas]);
    }

    public function tambah()
    {
        return view('petugas.tambah');
    }

    public function tambahaksi(Request $minta)
    {
        PetugasModel::create([
            'nip' => $minta->nip,
            'nama_petugas' => $minta->nama_petugas,
            'hp_petugas' => $minta->hp_petugas
        ]);

        return redirect('/petugas');
    }

    public function edit($id_petugas)
    {
        $datapetugas = PetugasModel::find($id_petugas);
        return view('petugas.edit', ['petugas' => $datapetugas]);
    }

    public function editaksi(Request $ambil)
    {
        PetugasModel::where('id_petugas', $ambil->id_petugas)->update([
            'nip' => $ambil->nip,
            'nama_petugas' => $ambil->nama_petugas,
            'hp_petugas' => $ambil->hp_petugas
        ]);

        return redirect('/petugas');
    }

    public function hapus($id_petugas)
    {
        PetugasModel::where('id_petugas', $id_petugas)->delete();
        return redirect('/petugas');
    }
}
