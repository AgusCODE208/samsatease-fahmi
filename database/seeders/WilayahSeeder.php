<?php

namespace Database\Seeders;

use App\Models\Wilayah;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WilayahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Wilayah::create([
            'kategori_id' => 1,
            'nama_wilayah' => 'RCK',
            'kode_bpkb' => 'W',
        ]);
        Wilayah::create([
            'kategori_id' => 1,
            'nama_wilayah' => 'SRG',
            'kode_bpkb' => 'W',
        ]);
        Wilayah::create([
            'kategori_id' => 2,
            'nama_wilayah' => 'PDL',
            'kode_bpkb' => 'W',
        ]);
        Wilayah::create([
            'kategori_id' => 2,
            'nama_wilayah' => 'CMH',
            'kode_bpkb' => 'W',
        ]);
        Wilayah::create([
            'kategori_id' => 3,
            'nama_wilayah' => 'KODYA',
            'kode_bpkb' => 'W',
        ]);
    }
}
