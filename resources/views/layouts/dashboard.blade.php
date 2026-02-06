<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Bagian Protokol dan Komunikasi Pimpinan</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            background: #f4f6f9;
            color: #1f2937;
        }

        header {
            background: #fff;
            border-bottom: 4px solid #c62828;
            padding: 12px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            font-size: 18px;
            font-weight: 700;
            color: #0f2a44;
        }

        nav a {
            margin-left: 16px;
            color: #0f2a44;
            font-weight: 600;
            text-decoration: none;
        }

        nav a:hover {
            color: #c62828;
        }

        main {
            max-width: 1100px;
            margin: 40px auto;
        }

        .dashboard-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .dashboard-buttons a {
            display: inline-block;
            padding: 16px 24px;
            background: #c62828;
            color: #fff;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .dashboard-buttons a:hover {
            background: #a81f1f;
        }
    </style>
</head>
<body>
    <header>
        <h1>Dashboard - {{ $user->role === 'admin' ? 'Admin' : 'Operator' }}</h1>
        <nav>
            <span>{{ $user->name }} ({{ $user->role }})</span>
            <form action="{{ route('logout') }}" method="POST" style="display:inline-block;">
                @csrf
                <button type="submit" style="border:none;background:none;color:#c62828;font-weight:600;cursor:pointer;">Logout</button>
            </form>
        </nav>
    </header>

    <main>
        <h2>Menu Dashboard</h2>
        <div class="dashboard-buttons">
            <!-- Tambah Berita -->
            <a href="{{ route('dashboard.berita.create') }}">➕ Tambah Berita</a>

            <!-- Tambah Pidato -->
            <a href="{{ route('dashboard.pidato.create') }}">➕ Tambah Pidato</a>

            <!-- Tambah Galeri Foto -->
            <a href="{{ route('dashboard.galeri.foto.create') }}">➕ Tambah Foto</a>

            <!-- Tambah Galeri Video -->
            <a href="{{ route('dashboard.galeri.video.create') }}">➕ Tambah Video</a>
        </div>

        <hr style="margin:40px 0;">

        <h3>Ringkasan Data</h3>
        <p>Di sini bisa ditampilkan statistik singkat: jumlah berita, pidato, galeri foto/video, dll.</p>
    </main>
</body>
</html>
