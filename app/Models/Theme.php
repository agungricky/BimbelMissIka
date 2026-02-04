<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Theme extends Model
{
    protected $fillable = [
        'logo',
        'navbar',
        'sidebar',
        'background',
        'user_id',
    ];

    function user() {
        return $this->belongsTo(User::class, 'user_id');
    }
}
