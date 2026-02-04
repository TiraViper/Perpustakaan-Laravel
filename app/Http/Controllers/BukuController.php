<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BukuModel;
use App\Models\PenulisModel;
use App\Models\PenerbitModel;

class BukuController extends Controller
{
    public function bukutampil()
    {
        $buku = BukuModel::with(['relasi_penulis', 'relasi_penerbit'])->get();
        return view('buku.bukutampil', compact('buku'));
    }

    public function tambah()
    {
        $penulis = PenulisModel::all();
        $penerbit = PenerbitModel::all();
        return view('buku.tambah', compact('penulis', 'penerbit'));
    }

    public function tambahaksi(Request $request)
    {
        BukuModel::create($request->only([
            'kode_buku',
            'judul',
            'tahun',
            'stok',
            'id_penulis',
            'id_penerbit'
        ]));

        return redirect('/buku');
    }

    public function edit($id_buku)
    {
        $buku = BukuModel::findOrFail($id_buku);
        $penulis = PenulisModel::all();
        $penerbit = PenerbitModel::all();

        return view('buku.edit', compact('buku', 'penulis', 'penerbit'));
    }

    public function editaksi(Request $request)
    {
        BukuModel::where('id_buku', $request->id_buku)->update($request->only([
            'kode_buku',
            'judul',
            'tahun',
            'stok',
            'id_penulis',
            'id_penerbit'
        ]));

        return redirect('/buku');
    }

    public function hapus($id_buku)
    {
        BukuModel::where('id_buku', $id_buku)->delete();
        return redirect('/buku');
    }
}
