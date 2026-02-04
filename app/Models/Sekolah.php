<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sekolah extends Model
{
    protected $fillable = [
        'nama_sekolah',
    ];

    function users() {
        return $this->hasMany(User::class, 'sekolah_id');
    }
}
