<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiswaModel extends Model
{
    protected $table = 'tb_siswa';
    protected $primaryKey = 'id_siswa';
    protected $fillable = ['id_siswa', 'nis', 'nama', 'kelas', 'alamat', 'no_hp'];
}
