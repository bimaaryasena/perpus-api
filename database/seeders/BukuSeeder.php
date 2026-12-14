<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BukuSeeder extends Seeder
{

    public function run(): void
    {
        $data = [];

        for ($i = 1; $i <=250; $i++) {

            $tahun = fake()->numberBEtween(2015, 2019);

            $data[] = [
                'kategori_id' => fake()->numberBetween(1, 2),
                'judul' => fake()->sentence(3),
                'penulis' => fake()->name(),
                'tahun' => $tahun,
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now()
            ];

        }

        foreach (array_chunk($data, 100 ) as $batch) {
            DB::table('bukus')->insert($batch);
        }
    }
}
