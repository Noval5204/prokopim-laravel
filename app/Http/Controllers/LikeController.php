<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    // Toggle like untuk publik (tidak perlu login)
    public function store(Request $request, $id)
    {
        $berita = Berita::findOrFail($id);

        // Cek session untuk like
        $liked = $request->session()->get('liked_'.$id, false);

        if ($liked) {
            $berita->likes()->where('session_id', session()->getId())->delete();
            $request->session()->forget('liked_'.$id);
        } else {
            $berita->likes()->create([
                'session_id' => session()->getId(),
            ]);
            $request->session()->put('liked_'.$id, true);
        }

        return response()->json([
            'count' => $berita->likes()->count()
        ]);
    }
}
