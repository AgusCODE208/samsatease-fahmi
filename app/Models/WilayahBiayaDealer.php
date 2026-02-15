<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WilayahBiayaDealer extends Model
{
    protected $table = 'wilayah_biaya_dealers';

    protected $fillable = [
        'wilayah_id','dealer_id','adm','jasa','stck'
    ];

    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class);
    }

    public function dealer()
    {
        return $this->belongsTo(Dealer::class);
    }
}
