<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kelas extends Model
{
    protected $table = 'kelas';
    
    protected $fillable = [
        'nama_kelas',
        'jenis_kelas',
        'status_kelas',
        'sampul_kelas',
        'program_belajar_id',
    ];

    function program_belajar()
    {
        return $this->belongsTo(Program_Belajar::class, 'program_belajar_id');
    }

    function kelas(){
        return $this->hasOne(Siswa_Kelas::class, 'kelas_id');
    }

    function pembelajaran(){
        return $this->hasMany(Pembelajaran::class, 'kelas_id');
    }
}
