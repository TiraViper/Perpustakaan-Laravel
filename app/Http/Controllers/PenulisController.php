<?php

namespace App\Http\Controllers;

use App\Models\PenulisModel;
use Illuminate\Http\Request;

class PenulisController extends Controller
{
    public function penulistampil()
    {
        $datapenulis = PenulisModel::all();
        return view('penulis.penulistampil', ['penulis' => $datapenulis]);
    }

    public function tambah()
    {
        return view('penulis.tambah');
    }

    public function tambahaksi(Request $minta)
    {
        PenulisModel::create([
            'nama_penulis' => $minta->nama_penulis,
            'hp_penulis' => $minta->hp_penulis
        ]);

        return redirect('/penulis');
    }

    public function edit($id_penulis)
    {
        $datapenulis = PenulisModel::find($id_penulis);
        return view('penulis.edit', ['penulis' => $datapenulis]);
    }

    public function editaksi(Request $ambil)
    {
        PenulisModel::where('id_penulis', $ambil->id_penulis)->update([
            'nama_penulis' => $ambil->nama_penulis,
            'hp_penulis' => $ambil->hp_penulis
        ]);

        return redirect('/penulis');
    }

    public function hapus($id_penulis)
    {
        PenulisModel::where('id_penulis', $id_penulis)->delete();
        return redirect('/penulis');
    }
}
