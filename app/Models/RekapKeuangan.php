<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RekapKeuangan extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanggal',
        'kategori_id',
        'total_faktur',
        'total_stck',
        'mutasi',
        'transfer',
        'sisa_lama', // <- INI YANG TIDAK ADA!
        'sisa_uang',
        'sisa_kurang',
        'exported_at',
        'printed_at'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'kategori_id' => 'integer',
        'total_faktur' => 'decimal:2',
        'total_stck' => 'decimal:2',
        'mutasi' => 'decimal:2',
        'transfer' => 'decimal:2',
        'sisa_lama' => 'decimal:2', // <- INI JUGA PERLU
        'sisa_uang' => 'decimal:2',
        'sisa_kurang' => 'decimal:2',
        'exported_at' => 'datetime',
        'printed_at' => 'datetime'
    ];

    public function jumlahStcks()
    {
        return $this->hasMany(JumlahStck::class);
    }

    public function fakturs()
    {
        return $this->hasMany(Faktur::class);
    }
}
