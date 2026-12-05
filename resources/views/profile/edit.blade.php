<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Beasify</title>
    <link rel="stylesheet" href="{{ asset('css/beasify.css') }}">
</head>
<body class="beasify-profile">

    <nav class="navbar">
        <div class="container navbar-inner">
            <a href="{{ route('home') }}" class="brand">
                <img src="{{ asset('images/logo.svg') }}" alt="Logo Beasify" class="beasify-logo">
                 <span>Beasify</span>
            </a>

            <div class="nav-links">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('scholarships.index') }}">Beasiswa</a>
                <a href="{{ route('favorites.index') }}">Favorit</a>

                @if (Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}">
                        Dashboard Admin
                    </a>
                @endif

                <a href="{{ route('profile.edit') }}" class="active">
                    {{ Auth::user()->name }}
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="nav-button">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main>
        <section class="profile-hero">
            <div class="container">
                <span class="profile-label">Pengaturan akun</span>

                <h1>Profil Saya</h1>

                <p>
                    Kelola informasi pribadi dan keamanan akunmu
                    dengan mudah.
                </p>
            </div>
        </section>

        <section class="profile-section">
            <div class="container profile-grid">

                <aside class="profile-sidebar">

                    <div class="profile-avatar">
                        {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                    </div>

                    <h2>{{ $user->name }}</h2>

                    <p class="profile-email">
                        {{ $user->email }}
                    </p>

                    <span class="profile-role">
                        {{ $user->role === 'admin' ? 'Administrator' : 'Member Beasify' }}
                    </span>

                    <div class="profile-menu">

                        <a href="#informasi-profil">
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.7">
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>
                            </svg>

                            Informasi profil
                        </a>

                        <a href="#keamanan-akun">
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.7">
                                <rect x="4" y="10" width="16" height="11" rx="2"/>
                                <path d="M8 10V6a4 4 0 0 1 8 0v4"/>
                            </svg>

                            Keamanan akun
                        </a>

                        <a href="{{ route('favorites.index') }}">
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.7">
                                <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8Z"/>
                            </svg>

                            Beasiswa favorit
                        </a>

                    </div>

                </aside>

                <div class="profile-content">

                    <div class="profile-card" id="informasi-profil">
                        @include('profile.partials.update-profile-information-form')
                    </div>

                    <div class="profile-card" id="keamanan-akun">
                        @include('profile.partials.update-password-form')
                    </div>

                    <div class="profile-card profile-danger-card">
                        @include('profile.partials.delete-user-form')
                    </div>

                </div>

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