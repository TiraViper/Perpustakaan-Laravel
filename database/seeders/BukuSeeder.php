<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        for ($i = 1; $i <= 30; $i++) {
            DB::table('tb_buku')->insert([
                'kode_buku'   => 'BK-' . $faker->unique()->numberBetween(100, 999),
                'judul'       => $faker->sentence(3),
                'tahun'       => $faker->numberBetween(2015, 2024),
                'stok'        => $faker->numberBetween(1, 20),
                'id_penulis'  => DB::table('tb_penulis')->inRandomOrder()->value('id_penulis'),
                'id_penerbit' => DB::table('tb_penerbit')->inRandomOrder()->value('id_penerbit'),
            ]);
        }
    }
}
