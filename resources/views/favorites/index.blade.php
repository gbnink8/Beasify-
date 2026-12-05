<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Favorit Beasiswa - Beasify</title>
    <link rel="stylesheet" href="{{ asset('css/beasify.css') }}">
</head>
<body>

    <nav class="navbar">
        <div class="container navbar-inner">
            <a href="{{ route('home') }}" class="brand">
                <img src="{{ asset('images/logo.svg') }}" alt="Logo Beasify" class="beasify-logo">
                 <span>Beasify</span>
            </a>

            <div class="nav-links">
                <a href="{{ route('home') }}">Home</a>

                <a href="{{ route('scholarships.index') }}">
                    Beasiswa
                </a>

                <a href="{{ route('favorites.index') }}" class="active">
                    Favorit
                </a>

                @auth
                    @if (Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}">
                            Dashboard Admin
                        </a>
                    @endif

                    <a href="{{ route('profile.edit') }}">
                        {{ Auth::user()->name }}
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit" class="nav-button">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="nav-button">
                        Masuk
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main>
        <section class="favorite-hero">
            <div class="container">
                <div class="favorite-hero-content">
                    <div>
                        <span class="favorite-label">
                            Koleksi pilihanmu
                        </span>

                        <h1>Beasiswa Favorit</h1>

                        <p>
                            Satu langkah lebih dekat dengan impianmu.
                            Lihat kembali beasiswa yang sudah kamu simpan.
                        </p>
                    </div>

                    <div class="favorite-hero-icon">
                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.2">
                            <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8Z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </section>

        <section class="favorite-list">
            <div class="container">

                @if (session('success'))
                    <div class="detail-success" role="status">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="favorite-list-heading">
                    <div>
                        <h2>Beasiswa tersimpan</h2>

                        <p>
                            {{ $scholarships->count() }} beasiswa dalam koleksimu
                        </p>
                    </div>

                    <a href="{{ route('scholarships.index') }}"
                       class="favorite-explore">
                        Jelajahi beasiswa &rarr;
                    </a>
                </div>

                @if ($scholarships->isEmpty())

                    <div class="favorite-empty">
                        <div class="favorite-empty-icon">
                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.5">
                                <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8Z"/>
                            </svg>
                        </div>

                        <h2>Belum ada beasiswa favorit</h2>

                        <p>
                            Yuk, temukan beasiswa yang cocok buat kamu
                            dan simpan di sini agar mudah ditemukan kembali.
                        </p>

                        <a href="{{ route('scholarships.index') }}"
                           class="favorite-empty-button">
                            Mulai cari beasiswa &rarr;
                        </a>
                    </div>

                @else

                    <div class="favorite-grid">

                        @foreach ($scholarships as $scholarship)

                            @php
                                $deadline = \Carbon\Carbon::parse($scholarship->deadline)->startOfDay();
                                $days = (int) today()->diffInDays($deadline, false);
                            @endphp

                            <article class="favorite-card">

                                <div class="favorite-card-top">
                                    <span class="status {{ $scholarship->status }}">
                                        ● {{ ucfirst($scholarship->status) }}
                                    </span>

                                    <form action="{{ route('favorites.destroy', $scholarship->id) }}"
                                            method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="favorite-heart"
                                                title="Hapus dari favorit"
                                                aria-label="Hapus dari favorit">

                                            <svg viewBox="0 0 24 24"
                                                 fill="currentColor"
                                                 stroke="currentColor"
                                                 stroke-width="1.5">
                                                <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8Z"/>
                                            </svg>

                                        </button>
                                    </form>
                                </div>

                                <h3>{{ $scholarship->name }}</h3>

                                <div class="favorite-provider">
                                    <span class="favorite-provider-logo">
                                        {{ strtoupper(substr($scholarship->provider, 0, 1)) }}
                                    </span>

                                    <p>{{ $scholarship->provider }}</p>
                                </div>

                                <div class="favorite-tags">
                                    <span>{{ $scholarship->category }}</span>
                                    <span>{{ $scholarship->education_level }}</span>
                                </div>

                                <div class="favorite-deadline">
                                    <span>
                                        Deadline: {{ $deadline->format('d-m-Y') }}
                                    </span>

                                    <strong>
                                        @if ($scholarship->status === 'closed' || $days < 0)
                                            Berakhir
                                        @elseif ($scholarship->status === 'upcoming')
                                            Segera dibuka
                                        @elseif ($days === 0)
                                            Hari terakhir!
                                        @else
                                            Sisa {{ $days }} hari
                                        @endif
                                    </strong>
                                </div>

                                <a href="{{ route('scholarships.show', $scholarship->id) }}"
                                   class="favorite-detail">
                                    Lihat detail &rarr;
                                </a>

                            </article>

                        @endforeach

                    </div>

                @endif

            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">

                <div>
                    <a href="{{ route('home') }}" class="brand">
                        <img src="{{ asset('images/logo.svg') }}" alt="Logo Beasify" class="beasify-logo">
                        <span>Beasify</span>
                    </a>

                    <p>
                        Platform informasi beasiswa untuk membantu
                        kamu menemukan lebih banyak kesempatan
                        dan meraih pendidikan impianmu.
                    </p>
                </div>

                <div>
                    <h3>Jelajahi</h3>

                    <a href="{{ route('home') }}">Home</a>
                    <a href="{{ route('scholarships.index') }}">Beasiswa</a>
                    <a href="{{ route('favorites.index') }}">Favorit</a>
                </div>

                <div>
                    <h3>Kategori Beasiswa</h3>

                    <a href="{{ route('scholarships.index', ['category' => 'Pemerintah']) }}">
                        Pemerintah
                    </a>

                    <a href="{{ route('scholarships.index', ['category' => 'Swasta']) }}">
                        Swasta
                    </a>

                    <a href="{{ route('scholarships.index', ['category' => 'Universitas']) }}">
                        Universitas
                    </a>
                </div>

            </div>

            <div class="footer-bottom">
                &copy; 2026 Beasify. All rights reserved.
            </div>
        </div>
    </footer>

</body>
</html>