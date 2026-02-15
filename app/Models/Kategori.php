<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $fillable = ['nama_kategori'];

    public function wilayahs()
    {
        return $this->hasMany(Wilayah::class);
    }
    public function biayaWilayah()
    {
        return $this->hasMany(WilayahBiayaKategori::class);
    }

}
