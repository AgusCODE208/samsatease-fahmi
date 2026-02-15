<?php

namespace Database\Seeders;

use App\Models\BiayaStck;
use App\Models\Wilayah;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BiayaStckSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
    {
        // Ambil ID wilayah
        $pdl = Wilayah::where('nama_wilayah', 'PDL')->first();
        $cmh = Wilayah::where('nama_wilayah', 'CMH')->first();
        $rck = Wilayah::where('nama_wilayah', 'RCK')->first();
        $srg = Wilayah::where('nama_wilayah', 'SRG')->first();

        /**
         * =========================
         * STCK CETAK
         * =========================
         */
        BiayaStck::create([
            'wilayah_id' => $pdl->id,
            'jenis'      => 'cetak',
            'harga'      => 202000,
        ]);

        BiayaStck::create([
            'wilayah_id' => $cmh->id,
            'jenis'      => 'cetak',
            'harga'      => 202000,
        ]);

        BiayaStck::create([
            'wilayah_id' => $rck->id,
            'jenis'      => 'cetak',
            'harga'      => 190000,
        ]);

        BiayaStck::create([
            'wilayah_id' => $srg->id,
            'jenis'      => 'cetak',
            'harga'      => 190000,
        ]);

        /**
         * =========================
         * STCK MANUAL (TIDAK DICETAK)
         * =========================
         */
        BiayaStck::create([
            'wilayah_id' => $rck->id,
            'jenis'      => 'manual',
            'harga'      => 100000,
        ]);

        BiayaStck::create([
            'wilayah_id' => $srg->id,
            'jenis'      => 'manual',
            'harga'      => 100000,
        ]);
    }
}
