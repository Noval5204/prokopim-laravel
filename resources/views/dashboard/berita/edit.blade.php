@extends('layouts.dashboard')

@section('title', 'Edit Berita')

@section('content')
    <div class="card shadow">
        <div class="card-body">
            <h3 class="mb-4">✏️ Edit Berita</h3>

            <form action="{{ route('dashboard.berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data"
                id="formBerita">
                @csrf
                @method('PUT')

                {{-- JUDUL --}}
                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input class="form-control" name="judul" value="{{ $berita->judul }}" required>
                </div>

                {{-- ULASAN --}}
                <div class="mb-3">
                    <label class="form-label">Ulasan Singkat</label>
                    <input class="form-control" name="ulasan" value="{{ $berita->ulasan }}">
                </div>

                {{-- TOOLBAR --}}
                <div class="word-toolbar mb-2">

                    {{-- FONT --}}
                    <select onchange="format('fontName', this.value)">
                        <option>Times New Roman</option>
                        <option>Arial</option>
                        <option>Calibri</option>
                        <option>Verdana</option>
                    </select>

                    {{-- SIZE --}}
                    <select onchange="format('fontSize', this.value)">
                        <option value="2">12</option>
                        <option value="3" selected>14</option>
                        <option value="4">16</option>
                        <option value="5">18</option>
                        <option value="6">24</option>
                    </select>

                    <span class="divider"></span>

                    {{-- FORMAT --}}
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

                    {{-- COLOR --}}
                    <input type="color" title="Text Color" onchange="format('foreColor', this.value)">
                    <input type="color" title="Highlight" onchange="format('hiliteColor', this.value)">

                    <span class="divider"></span>

                    {{-- ALIGN --}}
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

                    {{-- LIST --}}
                    <button type="button" onclick="format('insertUnorderedList')" title="Bullet">
                        <i class="fa-solid fa-list-ul"></i>
                    </button>
                    <button type="button" onclick="format('insertOrderedList')" title="Number">
                        <i class="fa-solid fa-list-ol"></i>
                    </button>

                    <span class="divider"></span>

                    {{-- INSERT --}}
                    <button type="button" onclick="insertLink()" title="Link">
                        <i class="fa-solid fa-link"></i>
                    </button>
                    <button type="button" onclick="insertImage()" title="Image">
                        <i class="fa-solid fa-image"></i>
                    </button>

                    <span class="divider"></span>

                    {{-- CLEAR --}}
                    <button type="button" onclick="format('removeFormat')" title="Clear">
                        <i class="fa-solid fa-eraser"></i>
                    </button>

                </div>

                {{-- EDITOR --}}
                <div class="mb-3">
                    <label class="form-label">Isi Berita</label>

                    <div id="editor" contenteditable="true" class="editor-box">
                        {!! $berita->isi !!}
                    </div>

                    <input type="hidden" name="isi" id="isi">
                </div>

                {{-- GAMBAR --}}
                <div class="mb-3">
                    <label class="form-label">Gambar Utama (Opsional)</label>
                    <input type="file" name="gambar" class="form-control">
                </div>

                <button class="btn btn-primary">💾 Update</button>
            </form>
        </div>
    </div>

    {{-- FONT AWESOME --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    {{-- STYLE --}}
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

    {{-- SCRIPT --}}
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
@endsection