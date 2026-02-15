<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BiayaStck extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'wilayah_id',
        'nama',
        'jenis',
        'harga'
    ];

    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class);
    }

    public function jumlahStcks()
    {
        return $this->hasMany(JumlahStck::class);
    }
}
