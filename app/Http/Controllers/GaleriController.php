<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    // PUBLIC
    public function index()
    {
        $fotos = Galeri::latest()->get();
        return view('galeri.foto.index', compact('fotos'));
    }

    // DASHBOARD UTAMA
    public function dashboard()
    {
        return view('galeri.index'); // Halaman pilih: Foto / Video
    }

    // DASHBOARD LIST
    public function dashboardIndex()
    {
        $fotos = Galeri::latest()->get();
        return view('galeri.foto.dashboard', compact('fotos'));
    }

    // CREATE
    public function create()
    {
        return view('galeri.foto.create');
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'gambar' => 'required|image|max:2048'
        ]);

        $path = $request->file('gambar')->store('galeri/foto', 'public');

        Galeri::create(['gambar' => $path]);

        return redirect()->route('dashboard.galeri.foto.index')
                         ->with('success', 'Foto berhasil ditambahkan');
    }

    // EDIT
    public function edit($id)
    {
        $foto = Galeri::findOrFail($id);
        return view('galeri.foto.edit', compact('foto'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $foto = Galeri::findOrFail($id);

        $request->validate([
            'gambar' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('gambar')) {
            if ($foto->gambar && Storage::disk('public')->exists($foto->gambar)) {
                Storage::disk('public')->delete($foto->gambar);
            }
            $foto->gambar = $request->file('gambar')->store('galeri/foto', 'public');
        }

        $foto->save();

        return redirect()->route('dashboard.galeri.foto.index')
                         ->with('success', 'Foto berhasil diperbarui');
    }

    // DESTROY
    public function destroy($id)
    {
        $foto = Galeri::findOrFail($id);

        if ($foto->gambar && Storage::disk('public')->exists($foto->gambar)) {
            Storage::disk('public')->delete($foto->gambar);
        }

        $foto->delete();

        return back()->with('success', 'Foto berhasil dihapus');
    }
}
