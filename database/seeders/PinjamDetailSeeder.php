<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use App\Models\PinjamdetailModel;
use App\Models\PinjamModel;
use App\Models\BukuModel;

class PinjamDetailSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        $pinjam = PinjamModel::all();
        $buku   = BukuModel::all();

        foreach ($pinjam as $p) {

            $jumlahBuku = $faker->numberBetween(1, 3);

            $bukuRandom = $buku->random($jumlahBuku);

            foreach ($bukuRandom as $b) {
                PinjamdetailModel::create([
                    'id_pinjam' => $p->id_pinjam,
                    'id_buku'   => $b->id_buku,
                ]);
            }
        }
    }
}
