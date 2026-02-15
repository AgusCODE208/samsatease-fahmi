<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faktur extends Model
{
        protected $fillable = [
        'dealer_id','type_id','wilayah_id', 'wilayah_beranak_id',
        'nama_pemilik','no_mesin','pajak','rekap_keuangan_id', 'adm2','exported_at','printed_at'

    ];

    public function rekapKeuangan()
    {
        return $this->belongsTo(RekapKeuangan::class);
    }

    public function dealer()
    {
        return $this->belongsTo(Dealer::class);
    }

    public function type()
    {
        return $this->belongsTo(Type::class);
    }

    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class);
    }
    public function proses() {
        return $this->hasOne(Proses::class);
    }
    public function stnk() {
        return $this->hasOne(Stnk::class);
    }
    public function bpkb() {
        return $this->hasOne(Bpkb::class);
    }
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
    public function wilayahBeranak()
    {
        return $this->belongsTo(WilayahBeranak::class);
    }


}
