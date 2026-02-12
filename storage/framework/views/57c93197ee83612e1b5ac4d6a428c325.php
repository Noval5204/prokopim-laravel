

<?php $__env->startSection('title', 'Galeri Video'); ?>

<?php $__env->startSection('content'); ?>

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

        <?php $__empty_1 = true; $__currentLoopData = $videos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $video): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="card shadow-sm border-0 mb-4 p-3">
                <div class="row align-items-start">

                    <!-- VIDEO -->
                    <div class="col-lg-4 col-md-5 mb-3 mb-md-0">
                        <div class="video-wrapper">
                            <?php if($video->file): ?>
                                <video controls>
                                    <source src="<?php echo e($video->url); ?>">
                                </video>
                            <?php elseif($video->youtube_id): ?>
                                <iframe src="<?php echo e($video->url); ?>" frameborder="0" allowfullscreen></iframe>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- KETERANGAN -->
                    <div class="col-lg-8 col-md-7">

                        <h5 class="fw-bold"><?php echo e($video->judul); ?></h5>

                        <small class="text-muted">
                            Diunggah pada <?php echo e($video->created_at->format('d M Y')); ?>

                        </small>

                        <p class="mt-3">
                            <?php echo e($video->deskripsi ?? 'Tidak ada deskripsi.'); ?>

                        </p>

                        <!-- LIKE / COMMENT / SHARE -->
                        <div class="d-flex align-items-center mt-3">

                            <span class="action-btn text-danger" onclick="likeVideo(this)">
                                ❤️ <span class="like-count">0</span>
                            </span>

                            <span class="action-btn text-primary" onclick="toggleComment(this)">
                                💬 Komentar
                            </span>

                            <span class="action-btn text-success" onclick="shareVideo('<?php echo e($video->judul); ?>')">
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
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="text-center">
                <p>Belum ada video tersedia.</p>
            </div>
        <?php endif; ?>

        <div class="d-flex justify-content-center mt-4">
            <?php echo e($videos->links()); ?>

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

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_sementara_prokopim\resources\views/galeri/video/index.blade.php ENDPATH**/ ?>