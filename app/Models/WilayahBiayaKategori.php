<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WilayahBiayaKategori extends Model
{
    protected $table = 'wilayah_biaya_kategoris';

    protected $fillable = [
        'wilayah_id',
        'wilayah_beranak_id',
        'adm'
    ];

    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class);
    }

    public function wilayahBeranak()
    {
        return $this->belongsTo(WilayahBeranak::class);
    }
}
