<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembelajaran extends Model
{
    protected $fillable = [
        'tanggal',
        'foto',
        'catatan',
        'kelas_id',
    ];

    function kelas(){
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    function pembayaran(){
        return $this->hasMany(Pembayaran::class, 'pembelajaran_id');
    }
}
