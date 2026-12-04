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
            <a href="{{ route('scholarships.index') }}">Beasiswa</a>
            <a href="{{ route('favorites.index') }}">Favorit</a>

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

            @if (Auth::user()->role === 'admin')
                 <a href="{{ route('admin.dashboard') }}">Admin</a>
            @endif
        </div>
    </nav>

    <main>
        <section class="hero">
            <h1>Temukan Beasiswa Impianmu!</h1>
            <p>Cari informasi beasiswa dengan mudah melalui Beasify.</p>

            <form action="{{ route('scholarships.index') }}" method="GET" class="search-box">
                <input type="text" name="search" placeholder="Cari beasiswa...">
                <button type="submit">Cari</button>
            </form>
        </section>

        <section class="scholarship">
            <h2>Beasiswa Terbaru</h2>

            <div class="card-container">
                @forelse ($scholarships as $scholarship)
                    <div class="card">
                        <span class="status {{ $scholarship->status }}">
                            {{ ucfirst($scholarship->status) }}
                        </span>

                        <h3>{{ $scholarship->name }}</h3>
                        <p>{{ $scholarship->provider }}</p>
                        <p>Kategori: {{ $scholarship->category }}</p>
                        <p>Jenjang: {{ $scholarship->education_level }}</p>
                        <p>Deadline: {{ date('d-m-Y', strtotime($scholarship->deadline)) }}</p>

                        <a href="{{ route('scholarships.show', $scholarship->id) }}" class="btn-detail">
                            Lihat Detail
                        </a>
                    </div>
                @empty
                    <p>Belum ada informasi beasiswa.</p>
                @endforelse
            </div>

            <div class="see-all">
                <a href="{{ route('scholarships.index') }}">
                    Lihat Semua Beasiswa &rarr;
                </a>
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
                <a href="{{ route('scholarships.index') }}">Beasiswa</a>
                <a href="#">Favorit</a>
            </div>
        </div>

        <div class="copyright">
            <p>&copy; 2026 Beasify. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>