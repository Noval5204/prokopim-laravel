<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    /*
    |=====================================================
    | PUBLIK
    |=====================================================
    */

    // List berita publik
    public function index()
    {
        $beritas = Berita::withCount(['likes', 'comments'])
            ->latest()
            ->paginate(10);

        return view('berita.index', compact('beritas'));
    }

    // Detail berita publik
    public function show($id)
    {
        $berita = Berita::with('comments')
            ->withCount(['likes', 'comments'])
            ->findOrFail($id);

        return view('berita.show', compact('berita'));
    }

    /*
    |=====================================================
    | DASHBOARD (ADMIN)
    |=====================================================
    */

    // 🔥 INI YANG KEMARIN BIKIN ERROR
    public function dashboardIndex()
    {
        $beritas = Berita::latest()->paginate(10);
        return view('dashboard.berita.index', compact('beritas'));
    }

    public function create()
    {
        return view('dashboard.berita.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul'   => 'required|string|max:255',
            'ulasan'  => 'nullable|string|max:255',
            'isi'     => 'required|string',
            'gambar'  => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('berita', 'public');
        }

        Berita::create($data);

        return redirect()
            ->route('dashboard.berita.index')
            ->with('success', 'Berita berhasil ditambahkan!');
    }

    public function edit(Berita $berita)
    {
        return view('dashboard.berita.edit', compact('berita'));
    }

    public function update(Request $request, Berita $berita)
    {
        $data = $request->validate([
            'judul'   => 'required|string|max:255',
            'ulasan'  => 'nullable|string|max:255',
            'isi'     => 'required|string',
            'gambar'  => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($berita->gambar) {
                Storage::disk('public')->delete($berita->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('berita', 'public');
        }

        $berita->update($data);

        return redirect()
            ->route('dashboard.berita.index')
            ->with('success', 'Berita berhasil diupdate!');
    }

    public function destroy(Berita $berita)
    {
        if ($berita->gambar) {
            Storage::disk('public')->delete($berita->gambar);
        }

        $berita->delete();

        return redirect()
            ->route('dashboard.berita.index')
            ->with('success', 'Berita berhasil dihapus!');
    }
}
