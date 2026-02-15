<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JumlahStck extends Model
{
    use HasFactory;

    protected $fillable = [
        'rekap_keuangan_id',
        'biaya_stck_id',
        'qty',
        'subtotal'
    ];

    public function rekap()
    {
        return $this->belongsTo(RekapKeuangan::class, 'rekap_keuangan_id');
    }

    public function biayaStck()
    {
        return $this->belongsTo(BiayaStck::class);
    }
}
