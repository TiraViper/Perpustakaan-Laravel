<?php

namespace App\Http\Controllers;

use App\Models\PenerbitModel;
use Illuminate\Http\Request;

class PenerbitController extends Controller
{
    public function penerbittampil()
    {
        $datapenerbit = PenerbitModel::all();
        return view('penerbit.penerbittampil', ['penerbit' => $datapenerbit]);
    }

    public function tambah()
    {
        return view('penerbit.tambah');
    }

    public function tambahaksi(Request $minta)
    {
        PenerbitModel::create([
            'nama_penerbit' => $minta->nama_penerbit,
            'kota' => $minta->kota,
            'isbn' => $minta->isbn
        ]);

        return redirect('/penerbit');
    }

    public function edit($id_penerbit)
    {
        $datapenerbit = PenerbitModel::find($id_penerbit);
        return view('penerbit.edit', ['penerbit' => $datapenerbit]);
    }

    public function editaksi(Request $ambil)
    {
        PenerbitModel::where('id_penerbit', $ambil->id_penerbit)->update([
            'nama_penerbit' => $ambil->nama_penerbit,
            'kota' => $ambil->kota,
            'isbn' => $ambil->isbn
        ]);

        return redirect('/penerbit');
    }

    public function hapus($id_penerbit)
    {
        PenerbitModel::where('id_penerbit', $id_penerbit)->delete();
        return redirect('/penerbit');
    }
}
