<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class PenerbitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        for ($i = 1; $i <= 50; $i++) {
            DB::table('tb_penerbit')->insert([
                'nama_penerbit' => $faker->company,
                'kota' => $faker->city,
                'isbn' => $faker->numberBetween(1000000000000, 9999999999999)
            ]);
        }
    }
}
