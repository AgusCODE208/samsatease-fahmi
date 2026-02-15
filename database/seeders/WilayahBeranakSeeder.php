<?php

namespace Database\Seeders;

use App\Models\WilayahBeranak;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WilayahBeranakSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        WilayahBeranak::create([
            'wilayah_id' => 5,
            'nama_wilayah_beranak' => 'BRT'
        ]);
        WilayahBeranak::create([
            'wilayah_id' => 5,
            'nama_wilayah_beranak' => 'TMR'
        ]);
        WilayahBeranak::create([
            'wilayah_id' => 5,
            'nama_wilayah_beranak' => 'TGH'
        ]);
    }
}
