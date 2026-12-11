<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    protected $table = 'kamar';

    protected $primaryKey = 'id_kamar';

    public $timestamps = false;

    protected $fillable = [
        'id_lokasi',
        'no_kamar',
        'tipe_kamar',
        'harga',
        'status',
        'deskripsi',
    ];
}
