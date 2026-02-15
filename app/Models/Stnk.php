<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stnk extends Model
{
    use HasFactory;

    protected $fillable = [
        'faktur_id',
        'proses_id',
        'no_polisi',
        'pajak',
        'tahun',
        'tahun_acc',
        'progresif_ke',
        'progresif_nominal',
        'total',
        'exported_at',
        'printed_at',
    ];

    public function faktur()
    {
        return $this->belongsTo(Faktur::class);
    }

    public function proses()
    {
        return $this->belongsTo(Proses::class);
    }

    public function bpkb()
    {
        return $this->hasOne(Bpkb::class);
    }

}
