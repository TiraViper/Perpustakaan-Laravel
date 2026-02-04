<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PinjamdetailModel extends Model
{
    protected $table = 'tb_pinjamdetail';
    protected $primaryKey = 'id_pinjamdetail';

    protected $fillable = [
        'id_pinjam',
        'id_buku'
    ];

    public function relasi_pinjam()
    {
        return $this->belongsTo(PinjamModel::class, 'id_pinjam', 'id_pinjam');
    }

    public function relasi_buku()
    {
        return $this->belongsTo(BukuModel::class, 'id_buku', 'id_buku');
    }
}
