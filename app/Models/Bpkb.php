<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bpkb extends Model
{
    protected $fillable = [
        'faktur_id','stnk_id','no_bpkb','exported_at','printed_at'
    ];

    public function faktur()
    {
        return $this->belongsTo(Faktur::class);
    }

    public function stnk()
    {
        return $this->belongsTo(Stnk::class);
    }
}
