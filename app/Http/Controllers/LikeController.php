<?php

namespace App\Http\Controllers;

use App\Models\Berita;

class LikeController extends Controller
{
    public function store(Berita $berita)
    {
        $berita->likes()->create();

        return response()->json([
            'count' => $berita->likes()->count()
        ]);
    }
}
