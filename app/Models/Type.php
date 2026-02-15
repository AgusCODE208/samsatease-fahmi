<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Type extends Model
{
    protected $fillable = [
        'merk_id','dealer_id','nama_type','pajak_normal'
    ];

    public function merk()
    {
        return $this->belongsTo(Merk::class);
    }

    public function dealer()
    {
        return $this->belongsTo(Dealer::class);
    }

    public function fakturs()
    {
        return $this->hasMany(Faktur::class);
    }
}
