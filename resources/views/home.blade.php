<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beasify - Informasi Beasiswa</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<nav>
    <h2>Beasify</h2>

    <div class="nav-menu">
        <a href="/">Home</a>
        <a href="#">Beasiswa</a>
        <a href="#">Favorit</a>

        @auth
            <a href="{{ route('profile.edit') }}">
                {{ Auth::user()->name }}
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">
                    Logout
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn-login">
                Login
            </a>
        @endauth
    </div>
</nav>

<main>
    <section class="hero">
        <h1>Temukan Beasiswa Impianmu!</h1>
        <p>Cari informasi beasiswa dengan mudah melalui Beasify.</p>

        <div class="search-box">
            <input type="text" placeholder="Cari beasiswa...">
            <button>Cari</button>
        </div>
    </section>

    <section class="scholarship">
    <h2>Beasiswa Terbaru</h2>

    <div class="card-container">

        <div class="card">
            <span class="status open">Open</span>
            <h3>Beasiswa A</h3>
            <p>Pemerintah</p>
            <p>Jenjang: S1</p>
            <p>Deadline: 30 Desember 2026</p>
            <a href="#" class="btn-detail">Lihat Detail</a>
        </div>

        <div class="card">
            <span class="status open">Open</span>
            <h3>Beasiswa B</h3>
            <p>Perusahaan Swasta</p>
            <p>Jenjang: S1</p>
            <p>Deadline: 30 Desember 2026</p>
            <a href="#" class="btn-detail">Lihat Detail</a>
        </div>

        <div class="card">
            <span class="status closed">Closed</span>
            <h3>Beasiswa C</h3>
            <p>Universitas</p>
            <p>Jenjang: S1</p>
            <p>Deadline: 30 Desember 2026</p>
            <a href="#" class="btn-detail">Lihat Detail</a>
        </div>

    </div>

    <div class="see-all">
        <a href="#">Lihat Semua Beasiswa &rarr;</a>
    </div>
    </section>
</main>
    <footer>
    <div class="footer-content">
        <div class="footer-info">
            <h2>Beasify</h2>
            <p>Platform informasi beasiswa untuk membantu meraih pendidikan impianmu.</p>
        </div>

        <div class="footer-menu">
            <h3>Navigasi</h3>
            <a href="/">Home</a>
            <a href="#">Beasiswa</a>
            <a href="#">Favorit</a>
        </div>
    </div>

    <div class="copyright">
        <p>&copy; 2026 Beasify. All rights reserved.</p>
    </div>
    </footer>

</body>
</html>