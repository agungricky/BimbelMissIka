<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $fillable = [
        'siswa_id',
        'nominal',
        'tanggal_bayar',
        'status_bayar',
        'pembelajaran_id',
    ];

    function pembelajaran(){
        return $this->belongsTo(Pembelajaran::class, 'pembelajaran_id');
    }
}
