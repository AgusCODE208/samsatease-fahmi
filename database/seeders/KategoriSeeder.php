<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    Kategori::create(['nama_kategori' => 'SRG/RCK']);
    Kategori::create(['nama_kategori' => 'PDL/CMH']);
    Kategori::create(['nama_kategori' => 'KODYA']);
    }
}
