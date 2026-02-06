<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    // PENTING: sesuaikan nama tabel
    protected $table = 'galeri_foto';

    protected $fillable = [
        'judul',
        'gambar', // SESUAI kolom di tabel
    ];
}
