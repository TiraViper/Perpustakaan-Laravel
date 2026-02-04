<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class PinjamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            DB::table('tb_pinjam')->insert([
                'id_siswa'    => DB::table('tb_siswa')->inRandomOrder()->value('id_siswa'),
                'id_petugas'  => DB::table('tb_petugas')->inRandomOrder()->value('id_petugas'),
                'waktu_pinjam' => now(),
            ]);
        }
    }
}
