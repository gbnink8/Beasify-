<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Beasiswa - Beasify</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <nav>
        <h2>Beasify Admin</h2>

        <div class="nav-menu">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('home') }}">Lihat Website</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <main class="admin-form-container">

        <a href="{{ route('admin.dashboard') }}" class="back-link">
            &larr; Kembali ke Dashboard
        </a>

        <h1>Tambah Beasiswa</h1>
        <p>Masukkan informasi beasiswa baru.</p>

        <div class="admin-form">
            <form action="{{ route('admin.scholarships.store') }}" method="POST">
                @csrf

                @include('admin.scholarships.form')
            </form>
        </div>

    </main>

    <footer>
        <div class="copyright">
            <p>&copy; 2026 Beasify. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>