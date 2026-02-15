<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WilayahBeranak extends Model
{
    protected $fillable = ['wilayah_id','nama_wilayah_beranak'];

    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class);
    }

    public function wilayahBiayaKategoris()
    {
        return $this->hasMany(WilayahBiayaKategori::class);
    }

    public function fakturs()
    {
        return $this->hasMany(Faktur::class);
    }
}
