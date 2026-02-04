<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PinjamdetailModel;

class PinjamModel extends Model
{
    protected $table = 'tb_pinjam';
    protected $primaryKey = 'id_pinjam';

    protected $fillable = [
        'id_pinjam',
        'id_siswa',
        'id_petugas',
        'waktu_pinjam'
    ];

    public function relasi_siswa()
    {
        return $this->belongsTo(
            SiswaModel::class,
            'id_siswa',
            'id_siswa'
        );
    }

    public function relasi_petugas()
    {
        return $this->belongsTo(
            PetugasModel::class,
            'id_petugas',
            'id_petugas'
        );
    }

    public function relasi_pinjamdetail()
    {
        return $this->hasMany(
            PinjamdetailModel::class,
            'id_pinjam',
            'id_pinjam'
        );
    }
}
