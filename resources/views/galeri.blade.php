@extends('layouts.app')

@section('title', 'Galeri')

@section('content')

<div class="card">
    <h2 style="margin-bottom:20px;">Galeri Kegiatan</h2>

    {{-- ACCORDION GALERI --}}
    <div class="accordion">

        {{-- ================= GALERI FOTO ================= --}}
        <div class="accordion-item">
            <button class="accordion-header">
                📸 Galeri Foto
                <span class="icon">+</span>
            </button>

            <div class="accordion-content">
                <div class="grid">
                    @forelse ($fotos as $foto)
                        <div class="box">
                            <img src="{{ asset('storage/galeri/'.$foto->gambar) }}"
                                 alt="{{ $foto->judul }}"
                                 style="width:100%; border-radius:10px; margin-bottom:10px;">
                            <strong>{{ $foto->judul }}</strong>
                            <p style="font-size:14px; color:#555;">
                                {{ $foto->deskripsi }}
                            </p>
                        </div>
                    @empty
                        <p>Belum ada foto.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- ================= GALERI VIDEO ================= --}}
        <div class="accordion-item">
            <button class="accordion-header">
                🎥 Galeri Video
                <span class="icon">+</span>
            </button>

            <div class="accordion-content">
                <div class="grid">
                    @forelse ($videos as $video)
                        <div class="box">
                            <iframe width="100%" height="200"
                                src="{{ str_replace('watch?v=', 'embed/', $video->video_url) }}"
                                frameborder="0"
                                allowfullscreen
                                style="border-radius:10px;">
                            </iframe>
                            <strong>{{ $video->judul }}</strong>
                            <p style="font-size:14px; color:#555;">
                                {{ $video->deskripsi }}
                            </p>
                        </div>
                    @empty
                        <p>Belum ada video.</p>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</div>

{{-- STYLE ACCORDION --}}
<style>
.accordion-item {
    margin-bottom: 15px;
}

.accordion-header {
    width: 100%;
    background: #0b3c5d;
    color: #fff;
    padding: 14px 20px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
    font-weight: 600;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.accordion-content {
    overflow: hidden;
    max-height: 0;
    transition: max-height .4s ease;
    margin-top: 10px;
}
</style>

{{-- JS ACCORDION --}}
<script>
document.querySelectorAll('.accordion-header').forEach(btn => {
    btn.addEventListener('click', () => {
        const content = btn.nextElementSibling;
        const icon = btn.querySelector('.icon');

        if (content.style.maxHeight) {
            content.style.maxHeight = null;
            icon.textContent = '+';
        } else {
            document.querySelectorAll('.accordion-content').forEach(c => {
                c.style.maxHeight = null;
            });
            document.querySelectorAll('.icon').forEach(i => i.textContent = '+');

            content.style.maxHeight = content.scrollHeight + 'px';
            icon.textContent = '−';
        }
    });
});
</script>

@endsection
