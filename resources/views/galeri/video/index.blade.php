@extends('layouts.app')

@section('title', 'Galeri Video')

@section('content')

    <style>
        .video-wrapper {
            width: 100%;
            aspect-ratio: 9 / 16;
            background: #000;
            overflow: hidden;
            border-radius: 12px;
        }

        .video-wrapper video,
        .video-wrapper iframe {
            width: 100%;
            height: 100%;
            object-fit: contain;
            background: #000;
        }

        .action-btn {
            cursor: pointer;
            margin-right: 15px;
            font-size: 14px;
        }

        .comment-box {
            display: none;
        }
    </style>

    <div class="container my-5">
        <h2 class="text-center mb-5">🎬 Galeri Video</h2>

        @forelse($videos as $video)
            <div class="card shadow-sm border-0 mb-4 p-3">
                <div class="row align-items-start">

                    <!-- VIDEO -->
                    <div class="col-lg-4 col-md-5 mb-3 mb-md-0">
                        <div class="video-wrapper">
                            @if($video->file)
                                <video controls>
                                    <source src="{{ $video->url }}">
                                </video>
                            @elseif($video->youtube_id)
                                <iframe src="{{ $video->url }}" frameborder="0" allowfullscreen></iframe>
                            @endif
                        </div>
                    </div>

                    <!-- KETERANGAN -->
                    <div class="col-lg-8 col-md-7">

                        <h5 class="fw-bold">{{ $video->judul }}</h5>

                        <small class="text-muted">
                            Diunggah pada {{ $video->created_at->format('d M Y') }}
                        </small>

                        <p class="mt-3">
                            {{ $video->deskripsi ?? 'Tidak ada deskripsi.' }}
                        </p>

                        <!-- LIKE / COMMENT / SHARE -->
                        <div class="d-flex align-items-center mt-3">

                            <span class="action-btn text-danger" onclick="likeVideo(this)">
                                ❤️ <span class="like-count">0</span>
                            </span>

                            <span class="action-btn text-primary" onclick="toggleComment(this)">
                                💬 Komentar
                            </span>

                            <span class="action-btn text-success" onclick="shareVideo('{{ $video->judul }}')">
                                🔗 Share
                            </span>

                        </div>

                        <!-- COMMENT SECTION -->
                        <div class="comment-box mt-3">
                            <input type="text" class="form-control mb-2 comment-input" placeholder="Tulis komentar...">
                            <button class="btn btn-sm btn-primary" onclick="addComment(this)">Kirim</button>
                            <div class="comment-list mt-2"></div>
                        </div>

                    </div>

                </div>
            </div>
        @empty
            <div class="text-center">
                <p>Belum ada video tersedia.</p>
            </div>
        @endforelse

        <div class="d-flex justify-content-center mt-4">
            {{ $videos->links() }}
        </div>

    </div>

    <script>
        function likeVideo(el) {
            let countSpan = el.querySelector(".like-count");
            let count = parseInt(countSpan.innerText);
            count++;
            countSpan.innerText = count;
        }

        function toggleComment(el) {
            let card = el.closest(".col-lg-8");
            let box = card.querySelector(".comment-box");
            box.style.display = box.style.display === "none" || box.style.display === "" ? "block" : "none";
        }

        function addComment(btn) {
            let card = btn.closest(".col-lg-8");
            let input = card.querySelector(".comment-input");
            let list = card.querySelector(".comment-list");

            if (input.value.trim() !== "") {
                let p = document.createElement("p");
                p.innerText = "• " + input.value;
                list.appendChild(p);
                input.value = "";
            }
        }

        function shareVideo(title) {
            const url = window.location.href;

            if (navigator.share) {
                navigator.share({
                    title: title,
                    text: title,
                    url: url
                }).catch((error) => console.log(error));
            } else {
                window.location.href = "whatsapp://send?text=" + encodeURIComponent(title + " - " + url);
            }
        }
    </script>

@endsection