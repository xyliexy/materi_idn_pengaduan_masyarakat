<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Taneman extends Model
{
    protected $table = 'tanemans';

    protected $fillable = [
        'nama_tanaman',
        'warna',
        'harga'
    ];
}
