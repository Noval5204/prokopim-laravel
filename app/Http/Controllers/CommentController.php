<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Berita $berita)
    {
        $request->validate([
            'nama' => 'required',
            'isi' => 'required'
        ]);

        $berita->comments()->create($request->all());

        return back();
    }
}
