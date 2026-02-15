<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dealer extends Model
{
    protected $fillable = [
        'merk_id','nama_dealer','nama_singkat'
    ];

    public function merk()
    {
        return $this->belongsTo(Merk::class);
    }

    public function types()
    {
        return $this->hasMany(Type::class);
    }

    public function wilayahBiaya()
    {
        return $this->hasMany(WilayahBiayaDealer::class);
    }

    public function fakturs()
    {
        return $this->hasMany(Faktur::class);
    }
}
