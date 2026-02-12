<?php

namespace App\Http\Controllers;

use App\Models\Pidato;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PidatoController extends Controller
{
    // ================= PUBLIK =================
    public function publicIndex(Request $request)
    {
        $query = Pidato::query();

        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        if ($request->filled('bulan')) {
            $query->where('bulan', str_pad($request->bulan, 2, '0', STR_PAD_LEFT));
        }

        $pidatos = $query->orderBy('tanggal', 'desc')->get();

        return view('pidato.index', compact('pidatos'));
    }

    // ================= DASHBOARD =================
    public function index(Request $request)
    {
        $query = Pidato::query();

        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        if ($request->filled('bulan')) {
            $query->where('bulan', str_pad($request->bulan, 2, '0', STR_PAD_LEFT));
        }

        $pidatos = $query->orderBy('tanggal', 'desc')->get();

        return view('pidato.index', compact('pidatos'));
    }

    public function create()
    {
        return view('pidato.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'file_pidato' => 'required|mimes:doc,docx,pdf|max:10240',
        ]);

        $path = $request->file('file_pidato')->store('pidato', 'public');

        Pidato::create([
            'judul' => $request->judul,
            'tanggal' => $request->tanggal,
            'tahun' => date('Y', strtotime($request->tanggal)),
            'bulan' => date('m', strtotime($request->tanggal)),
            'file_pidato' => $path,
        ]);

        return redirect()->route('dashboard.pidato.index')
            ->with('success', 'Pidato berhasil diupload');
    }

    public function edit(Pidato $pidato)
    {
        return view('pidato.edit', compact('pidato'));
    }

    public function update(Request $request, Pidato $pidato)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'file_pidato' => 'nullable|mimes:doc,docx,pdf|max:10240',
        ]);

        $pidato->update([
            'judul' => $request->judul,
            'tanggal' => $request->tanggal,
            'tahun' => date('Y', strtotime($request->tanggal)),
            'bulan' => date('m', strtotime($request->tanggal)),
        ]);

        if ($request->file('file_pidato')) {
            Storage::disk('public')->delete($pidato->file_pidato);

            $pidato->update([
                'file_pidato' => $request->file('file_pidato')->store('pidato', 'public')
            ]);
        }

        return redirect()->route('dashboard.pidato.index')
            ->with('success', 'Pidato berhasil diperbarui');
    }

    public function destroy(Pidato $pidato)
    {
        Storage::disk('public')->delete($pidato->file_pidato);
        $pidato->delete();

        return redirect()->route('dashboard.pidato.index')
            ->with('success', 'Pidato berhasil dihapus');
    }
}
