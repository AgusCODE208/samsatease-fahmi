<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wilayah extends Model
{
    protected $fillable = ['kategori_id', 'nama_wilayah', 'kode_bpkb'];

    // 🔹 Kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function wilayahBeranaks()
    {
        return $this->hasMany(WilayahBeranak::class);
    }

    public function wilayahBiayaDealers()
    {
        return $this->hasMany(WilayahBiayaDealer::class);
    }

    public function wilayahBiayaKategoris()
    {
        return $this->hasMany(WilayahBiayaKategori::class);
    }

    public function biayaStcks()
    {
        return $this->hasMany(BiayaStck::class);
    }

    public function fakturs()
    {
        return $this->hasMany(Faktur::class);
    }
}
