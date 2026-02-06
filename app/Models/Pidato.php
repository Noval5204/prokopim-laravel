<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pidato extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'tanggal',
        'tahun',
        'bulan',
        'file_pidato',
    ];

    // Cast tanggal ke Carbon otomatis
    protected $casts = [
        'tanggal' => 'date',
    ];
}
