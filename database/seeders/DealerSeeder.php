<?php

namespace Database\Seeders;

use App\Models\Dealer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DealerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Dealer::create([
            'merk_id' => 1,
            'nama_dealer' => 'CV NAGAMAS MOTOR',
            'nama_singkat' => null,
        ]);
        Dealer::create([
            'merk_id' => 1,
            'nama_dealer' => 'PT. DAYA ADICIPTA MOTORA',
            'nama_singkat' => null,
        ]);
        Dealer::create([
            'merk_id' => 1,
            'nama_dealer' => 'EKASURYA WIJAYA',
            'nama_singkat' => null,
        ]);
        Dealer::create([
            'merk_id' => 1,
            'nama_dealer' => 'WIJAYA MOTOR',
            'nama_singkat' => null,
        ]);
        Dealer::create([
            'merk_id' => 1,
            'nama_dealer' => 'PT. SINAR REJEKI LEMBANG',
            'nama_singkat' => null,
        ]);
        Dealer::create([
            'merk_id' => 2,
            'nama_dealer' => 'SENTRAYASA PRIMA',
            'nama_singkat' => null,
        ]);
        Dealer::create([
            'merk_id' => 2,
            'nama_dealer' => 'GERBANG CAHAYA ',
            'nama_singkat' => null,
        ]);
        Dealer::create([
            'merk_id' => 2,
            'nama_dealer' => 'SENTRA ANUGERAH MANDIRI (DU)',
            'nama_singkat' => null,
        ]);
        Dealer::create([
            'merk_id' => 2,
            'nama_dealer' => 'SENTRA ANUGERAH MANDIRI (SINAR)',
            'nama_singkat' => null,
        ]);
        Dealer::create([
            'merk_id' => 2,
            'nama_dealer' => 'PT. ARTHA CITRA HARMONI',
            'nama_singkat' => null,
        ]);
        Dealer::create([
            'merk_id' => 2,
            'nama_dealer' => 'GERBANG CAHAYA (GC FSS)',
            'nama_singkat' => null,
        ]);
        Dealer::create([
            'merk_id' => 2,
            'nama_dealer' => 'GERBANG CAHAYA (JONI)',
            'nama_singkat' => null,
        ]);
        Dealer::create([
            'merk_id' => 2,
            'nama_dealer' => 'GERBANG CAHAYA (JONI FSS)',
            'nama_singkat' => null,
        ]);
    }
}
