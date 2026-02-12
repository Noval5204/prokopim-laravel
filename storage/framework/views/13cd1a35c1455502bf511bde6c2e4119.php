

<?php $__env->startSection('title', 'Tambah Berita'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container">
        <h2 class="mb-4">📝 Tambah Berita</h2>

        <form method="POST" action="<?php echo e(route('dashboard.berita.store')); ?>" enctype="multipart/form-data" id="formBerita">
            <?php echo csrf_field(); ?>

            
            <div class="mb-3">
                <label class="form-label">Judul</label>
                <input type="text" name="judul" class="form-control" required>
            </div>

            
            <div class="mb-3">
                <label class="form-label">Ulasan Singkat</label>
                <textarea name="ulasan" class="form-control" rows="3"></textarea>
            </div>

            
            <div class="word-toolbar mb-2">

                
                <select onchange="format('fontName', this.value)">
                    <option>Times New Roman</option>
                    <option>Arial</option>
                    <option>Calibri</option>
                    <option>Verdana</option>
                </select>

                
                <select onchange="format('fontSize', this.value)">
                    <option value="2">12</option>
                    <option value="3" selected>14</option>
                    <option value="4">16</option>
                    <option value="5">18</option>
                    <option value="6">24</option>
                </select>

                <span class="divider"></span>

                
                <button type="button" onclick="format('bold')" title="Bold">
                    <i class="fa-solid fa-bold"></i>
                </button>
                <button type="button" onclick="format('italic')" title="Italic">
                    <i class="fa-solid fa-italic"></i>
                </button>
                <button type="button" onclick="format('underline')" title="Underline">
                    <i class="fa-solid fa-underline"></i>
                </button>
                <button type="button" onclick="format('strikeThrough')" title="Strike">
                    <i class="fa-solid fa-strikethrough"></i>
                </button>

                <span class="divider"></span>

                
                <input type="color" title="Text Color" onchange="format('foreColor', this.value)">
                <input type="color" title="Highlight" onchange="format('hiliteColor', this.value)">

                <span class="divider"></span>

                
                <button type="button" onclick="format('justifyLeft')" title="Left">
                    <i class="fa-solid fa-align-left"></i>
                </button>
                <button type="button" onclick="format('justifyCenter')" title="Center">
                    <i class="fa-solid fa-align-center"></i>
                </button>
                <button type="button" onclick="format('justifyRight')" title="Right">
                    <i class="fa-solid fa-align-right"></i>
                </button>
                <button type="button" onclick="format('justifyFull')" title="Justify">
                    <i class="fa-solid fa-align-justify"></i>
                </button>

                <span class="divider"></span>

                
                <button type="button" onclick="format('insertUnorderedList')" title="Bullet">
                    <i class="fa-solid fa-list-ul"></i>
                </button>
                <button type="button" onclick="format('insertOrderedList')" title="Number">
                    <i class="fa-solid fa-list-ol"></i>
                </button>
                <button type="button" onclick="format('outdent')" title="Outdent">
                    <i class="fa-solid fa-outdent"></i>
                </button>
                <button type="button" onclick="format('indent')" title="Indent">
                    <i class="fa-solid fa-indent"></i>
                </button>

                <span class="divider"></span>

                
                <button type="button" onclick="insertLink()" title="Link">
                    <i class="fa-solid fa-link"></i>
                </button>
                <button type="button" onclick="insertImage()" title="Image">
                    <i class="fa-solid fa-image"></i>
                </button>

                <span class="divider"></span>

                
                <button type="button" onclick="format('removeFormat')" title="Clear">
                    <i class="fa-solid fa-eraser"></i>
                </button>

            </div>

            
            <div class="mb-3">
                <label class="form-label">Isi Berita</label>

                <div id="editor" contenteditable="true" class="editor-box">
                </div>

                <input type="hidden" name="isi" id="isi">
            </div>

            
            <div class="mb-3">
                <label class="form-label">Gambar Utama</label>
                <input type="file" name="gambar" class="form-control">
            </div>

            <button class="btn btn-primary">💾 Simpan</button>
        </form>
    </div>

    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    
    <style>
        .word-toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 3px;
            background: #f3f3f3;
            border: 1px solid #cfcfcf;
            padding: 6px;
        }

        .word-toolbar button {
            width: 32px;
            height: 32px;
            border: 1px solid #cfcfcf;
            background: white;
            cursor: pointer;
            border-radius: 2px;
        }

        .word-toolbar button:hover {
            background: #e6e6e6;
        }

        .word-toolbar select {
            height: 32px;
            border: 1px solid #cfcfcf;
            font-size: 13px;
        }

        .word-toolbar input[type=color] {
            width: 32px;
            height: 32px;
            padding: 0;
            border: 1px solid #cfcfcf;
        }

        .divider {
            width: 1px;
            height: 24px;
            background: #bbb;
            margin: 0 4px;
        }

        .editor-box {
            min-height: 350px;
            border: 1px solid #cfcfcf;
            padding: 15px;
            font-family: "Times New Roman";
            font-size: 14px;
            background: white;
        }
    </style>

    
    <script>
        function format(cmd, value = null) {
            document.execCommand(cmd, false, value);
            document.getElementById('editor').focus();
        }

        function insertLink() {
            let url = prompt('Masukkan URL');
            if (url) format('createLink', url);
        }

        function insertImage() {
            let url = prompt('Masukkan URL gambar');
            if (url) format('insertImage', url);
        }

        document.getElementById('formBerita').addEventListener('submit', function () {
            document.getElementById('isi').value =
                document.getElementById('editor').innerHTML;
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\website_sementara_prokopim\resources\views/dashboard/berita/create.blade.php ENDPATH**/ ?>