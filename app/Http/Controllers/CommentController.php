<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, $id)
    {
        $berita = Berita::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'komentar' => 'required|string|max:1000',
        ]);

        $berita->comments()->create([
            'nama' => $request->nama,
            'komentar' => $request->komentar,
        ]);

        return redirect()->route('berita.show', $id)->with('success', 'Komentar berhasil ditambahkan!');
    }
}
