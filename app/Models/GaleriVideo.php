<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GaleriVideo extends Model
{
    protected $table = 'galeri_video';

    protected $fillable = [
        'judul',
        'deskripsi',
        'file',
        'youtube_id'
    ];

    public function getUrlAttribute()
    {
        if ($this->file) {
            return asset('storage/' . $this->file);
        }

        if ($this->youtube_id) {
            return 'https://www.youtube.com/embed/' . $this->youtube_id;
        }

        return null;
    }
}
