<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Merk extends Model
{
    protected $fillable = ['nama_merk'];

    public function dealers()
    {
        return $this->hasMany(Dealer::class);
    }

    public function types()
    {
        return $this->hasMany(Type::class);
    }
}
