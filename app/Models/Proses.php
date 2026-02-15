<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proses extends Model
{
    protected $fillable = [
        'faktur_id','adm1','jasa','stck'
    ];

    public function faktur()
    {
        return $this->belongsTo(Faktur::class);
    }
}
