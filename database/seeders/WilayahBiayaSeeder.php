<?php

namespace Database\Seeders;

use App\Models\WilayahBiayaDealer;
use App\Models\WilayahBiayaKategori;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WilayahBiayaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        WilayahBiayaKategori::create([
            'wilayah_id' => 4,
            'wilayah_beranak_id' => null,
            'adm' => '1348000'
        ]);
        WilayahBiayaKategori::create([
            'wilayah_id' => 3,
            'wilayah_beranak_id' => null,
            'adm' => '1348000'
        ]);
        WilayahBiayaKategori::create([
            'wilayah_id' => 2,
            'wilayah_beranak_id' => null,
            'adm' => '1335000'
        ]);
        WilayahBiayaKategori::create([
            'wilayah_id' => 1,
            'wilayah_beranak_id' => null,
            'adm' => '1335000'
        ]);

        // Wijaya motor
        WilayahBiayaDealer::create([
            'wilayah_id' => 5,
            'dealer_id' => 4,
            'adm' => '1410000',
            'jasa' => '20000',
            'stck' => '200000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 4,
            'dealer_id' => 4,
            'adm' => '1460000',
            'jasa' => '20000',
            'stck' => '220000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 3,
            'dealer_id' => 4,
            'adm' => '1460000',
            'jasa' => '20000',
            'stck' => '220000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 2,
            'dealer_id' => 4,
            'adm' => '1470000',
            'jasa' => '20000',
            'stck' => '210000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 1,
            'dealer_id' => 4,
            'adm' => '1470000',
            'jasa' => '20000',
            'stck' => '210000'
        ]);

        //ekasurya wijaya
        WilayahBiayaDealer::create([
            'wilayah_id' => 5,
            'dealer_id' => 3,
            'adm' => '1410000',
            'jasa' => '20000',
            'stck' => '200000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 4,
            'dealer_id' => 3,
            'adm' => '1460000',
            'jasa' => '20000',
            'stck' => '220000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 3,
            'dealer_id' => 3,
            'adm' => '1460000',
            'jasa' => '20000',
            'stck' => '220000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 2,
            'dealer_id' => 3,
            'adm' => '1470000',
            'jasa' => '20000',
            'stck' => '220000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 1,
            'dealer_id' => 3,
            'adm' => '1470000',
            'jasa' => '20000',
            'stck' => '220000'
        ]);

        // pt sinar rezeki lembang
        WilayahBiayaDealer::create([
            'wilayah_id' => 5,
            'dealer_id' => 5,
            'adm' => '1420000',
            'jasa' => '20000',
            'stck' => '200000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 1,
            'dealer_id' => 5,
            'adm' => '1535000',
            'jasa' => '20000',
            'stck' => '210000'
        ]);

        // sentrayasa prima
        WilayahBiayaDealer::create([
            'wilayah_id' => 5,
            'dealer_id' => 6,
            'adm' => '1420000',
            'jasa' => '20000',
            'stck' => '200000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 1,
            'dealer_id' => 6,
            'adm' => '1550000',
            'jasa' => '20000',
            'stck' => '210000'
        ]);

        // du
        WilayahBiayaDealer::create([
            'wilayah_id' => 4,
            'dealer_id' => 8,
            'adm' => '1525000',
            'jasa' => '20000',
            'stck' => '220000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 3,
            'dealer_id' => 8,
            'adm' => '1525000',
            'jasa' => '20000',
            'stck' => '220000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 2,
            'dealer_id' => 8,
            'adm' => '1525000',
            'jasa' => '20000',
            'stck' => '210000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 1,
            'dealer_id' => 8,
            'adm' => '1525000',
            'jasa' => '20000',
            'stck' => '210000'
        ]);

        // mandiri
        WilayahBiayaDealer::create([
            'wilayah_id' => 4,
            'dealer_id' => 9,
            'adm' => '1525000',
            'jasa' => '20000',
            'stck' => '220000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 3,
            'dealer_id' => 9,
            'adm' => '1525000',
            'jasa' => '20000',
            'stck' => '220000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 2,
            'dealer_id' => 9,
            'adm' => '1525000',
            'jasa' => '20000',
            'stck' => '210000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 1,
            'dealer_id' => 9,
            'adm' => '1525000',
            'jasa' => '20000',
            'stck' => '210000'
        ]);

        // joni
        WilayahBiayaDealer::create([
            'wilayah_id' => 5,
            'dealer_id' => 12,
            'adm' => '1415000',
            'jasa' => '20000',
            'stck' => '200000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 4,
            'dealer_id' => 12,
            'adm' => '1535000',
            'jasa' => '20000',
            'stck' => '220000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 3,
            'dealer_id' => 12,
            'adm' => '1535000',
            'jasa' => '20000',
            'stck' => '220000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 2,
            'dealer_id' => 12,
            'adm' => '1540000',
            'jasa' => '20000',
            'stck' => '210000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 1,
            'dealer_id' => 12,
            'adm' => '1540000',
            'jasa' => '20000',
            'stck' => '220000'
        ]);

        // joni fss
        WilayahBiayaDealer::create([
            'wilayah_id' => 5,
            'dealer_id' => 13,
            'adm' => '1415000',
            'jasa' => '20000',
            'stck' => '200000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 4,
            'dealer_id' => 13,
            'adm' => '1535000',
            'jasa' => '20000',
            'stck' => '220000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 3,
            'dealer_id' => 13,
            'adm' => '1535000',
            'jasa' => '20000',
            'stck' => '220000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 2,
            'dealer_id' => 13,
            'adm' => '1540000',
            'jasa' => '20000',
            'stck' => '210000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 1,
            'dealer_id' => 13,
            'adm' => '1540000',
            'jasa' => '20000',
            'stck' => '210000'
        ]);

        // gc
        WilayahBiayaDealer::create([
            'wilayah_id' => 5,
            'dealer_id' => 7,
            'adm' => '1415000',
            'jasa' => '20000',
            'stck' => '200000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 4,
            'dealer_id' => 7,
            'adm' => '1535000',
            'jasa' => '20000',
            'stck' => '220000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 3,
            'dealer_id' => 7,
            'adm' => '1535000',
            'jasa' => '20000',
            'stck' => '220000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 2,
            'dealer_id' => 7,
            'adm' => '1540000',
            'jasa' => '20000',
            'stck' => '210000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 1,
            'dealer_id' => 7,
            'adm' => '1540000',
            'jasa' => '20000',
            'stck' => '210000'
        ]);

        // gc fss
        WilayahBiayaDealer::create([
            'wilayah_id' => 5,
            'dealer_id' => 11,
            'adm' => '1415000',
            'jasa' => '20000',
            'stck' => '200000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 4,
            'dealer_id' => 11,
            'adm' => '1535000',
            'jasa' => '20000',
            'stck' => '220000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 3,
            'dealer_id' => 11,
            'adm' => '1535000',
            'jasa' => '20000',
            'stck' => '220000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 2,
            'dealer_id' => 11,
            'adm' => '1540000',
            'jasa' => '20000',
            'stck' => '210000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 1,
            'dealer_id' => 11,
            'adm' => '1540000',
            'jasa' => '20000',
            'stck' => '210000'
        ]);

        // pt daya
        WilayahBiayaDealer::create([
            'wilayah_id' => 5,
            'dealer_id' => 2,
            'adm' => '1410000',
            'jasa' => '20000',
            'stck' => '200000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 4,
            'dealer_id' => 2,
            'adm' => '1525000',
            'jasa' => '20000',
            'stck' => '220000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 3,
            'dealer_id' => 2,
            'adm' => '1525000',
            'jasa' => '20000',
            'stck' => '220000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 2,
            'dealer_id' => 2,
            'adm' => '1535000',
            'jasa' => '20000',
            'stck' => '210000'
        ]);
        WilayahBiayaDealer::create([
            'wilayah_id' => 1,
            'dealer_id' => 2,
            'adm' => '1535000',
            'jasa' => '20000',
            'stck' => '210000'
        ]);
    }
}
