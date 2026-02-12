<?php

namespace App\Http\Controllers;

use App\Models\GaleriVideo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriVideoController extends Controller
{
    /* ===========================
       PUBLIC PAGE
    =========================== */
    public function index()
    {
        $videos = GaleriVideo::latest()->paginate(9);
        return view('galeri.video.index', compact('videos'));
    }

    /* ===========================
       DASHBOARD PAGE
    =========================== */
    public function dashboardIndex()
    {
        $videos = GaleriVideo::latest()->paginate(10);
        return view('galeri.video.dashboard', compact('videos'));
    }

    public function create()
    {
        return view('galeri.video.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'file' => 'nullable|file|mimes:mp4,mov,avi|max:102400',
            'youtube_id' => 'nullable|string|max:255',
        ]);

        if (!$request->file('file') && !$request->youtube_id) {
            return back()
                ->withErrors(['file' => 'Upload file atau isi YouTube ID'])
                ->withInput();
        }

        $filePath = null;

        if ($request->hasFile('file')) {
            $filePath = $request->file('file')
                ->store('galeri/video', 'public');
        }

        GaleriVideo::create([
            'judul' => $request->judul,
            'file' => $filePath,
            'youtube_id' => $request->youtube_id,
        ]);

        return redirect()
            ->route('dashboard.galeri.video.index')
            ->with('success', 'Video berhasil ditambahkan');
    }

    public function edit($id)
    {
        $video = GaleriVideo::findOrFail($id);
        return view('galeri.video.edit', compact('video'));
    }

    public function update(Request $request, $id)
    {
        $video = GaleriVideo::findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'file' => 'nullable|file|mimes:mp4,mov,avi|max:102400',
            'youtube_id' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('file')) {

            if ($video->file && Storage::disk('public')->exists($video->file)) {
                Storage::disk('public')->delete($video->file);
            }

            $video->file = $request->file('file')
                ->store('galeri/video', 'public');
        }

        $video->judul = $request->judul;
        $video->youtube_id = $request->youtube_id;
        $video->save();

        return redirect()
            ->route('dashboard.galeri.video.index')
            ->with('success', 'Video berhasil diperbarui');
    }

    public function destroy($id)
    {
        $video = GaleriVideo::findOrFail($id);

        if ($video->file && Storage::disk('public')->exists($video->file)) {
            Storage::disk('public')->delete($video->file);
        }

        $video->delete();

        return back()->with('success', 'Video berhasil dihapus');
    }
}
