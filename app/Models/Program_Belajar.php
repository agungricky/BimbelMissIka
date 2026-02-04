<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program_Belajar extends Model
{
    protected $fillable = [
        'nama_program',
        'jenis_program',
        'harga',
    ];

    function kelas()
    {
        return $this->hasMany(Kelas::class, 'program_belajar_id');
    }
}
