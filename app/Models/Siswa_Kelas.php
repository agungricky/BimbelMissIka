<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa_Kelas extends Model
{
    protected $table = 'siswa_kelass';
    protected $fillable = [
        'user_id',
        'kelas_id',
    ];

    function siswa() {
        return $this->belongsTo(User::class, 'user_id');
    }

    function kelas() {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }
}
