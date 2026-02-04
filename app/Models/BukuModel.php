<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BukuModel extends Model
{
    protected $table = 'tb_buku';
    protected $primaryKey = 'id_buku';
    protected $fillable = [
        'id_buku',
        'kode_buku',
        'judul',
        'stok',
        'tahun_terbit',
        'id_penerbit',
        'id_penulis'
    ];

    public function relasi_penulis()
    {
        return $this->belongsTo(PenulisModel::class, 'id_penulis', 'id_penulis');
    }

    public function relasi_penerbit()
    {
        return $this->belongsTo(PenerbitModel::class, 'id_penerbit', 'id_penerbit');
    }

    public function relasi_pinjamdetail()
    {
        return $this->hasMany(PinjamdetailModel::class, 'id_buku', 'id_buku');
    }
}
