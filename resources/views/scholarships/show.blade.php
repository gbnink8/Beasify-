<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $scholarship->name }} - Beasify</title>
    <link rel="stylesheet" href="{{ asset('css/beasify.css') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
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
                <a href="{{ route('scholarships.index') }}" class="active">Beasiswa</a>
                <a href="{{ route('favorites.index') }}">Favorit</a>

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

    @php
        $deadline = \Carbon\Carbon::parse($scholarship->deadline)->startOfDay();
        $days = (int) today()->diffInDays($deadline, false);
    @endphp

    <main>
        <section class="detail-hero">
            <div class="container">
                <a href="{{ route('scholarships.index') }}" class="detail-back">
                    &larr; Kembali ke daftar beasiswa
                </a>

                <div>
                    <span class="status {{ $scholarship->status }}">
                        ● {{ ucfirst($scholarship->status) }}
                    </span>
                </div>

                <h1>{{ $scholarship->name }}</h1>

                <p class="detail-provider">
                    {{ $scholarship->provider }}
                </p>

                <div class="detail-tags">
                    <span>{{ $scholarship->category }}</span>
                    <span>Jenjang {{ $scholarship->education_level }}</span>
                </div>
            </div>
        </section>

        <section class="detail-section">
            <div class="container">

                @if (session('success'))
                    <div class="detail-success" role="status">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="detail-grid">

                    <div class="detail-main">

                        <div class="detail-panel">
                            <div class="panel-heading">
                                <span class="panel-icon">
                                    <svg viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.7">
                                        <path d="M12 5v15"/>
                                        <path d="M12 5C8 2 4 3 2 4v15c4-2 7-1 10 1"/>
                                        <path d="M12 5c4-3 8-2 10-1v15c-4-2-7-1-10 1"/>
                                    </svg>
                                </span>

                                <h2>Tentang Beasiswa</h2>
                            </div>

                            <p>{{ $scholarship->description }}</p>
                        </div>

                        <div class="detail-panel">
                            <div class="panel-heading">
                                <span class="panel-icon">
                                    <svg viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.7">
                                        <rect x="5" y="3" width="14"
                                              height="18" rx="2"/>
                                        <path d="m8 12 3 3 5-6"/>
                                    </svg>
                                </span>

                                <h2>Persyaratan</h2>
                            </div>

                            <p>{{ $scholarship->requirements }}</p>
                        </div>

                        <div class="detail-panel">
                            <div class="panel-heading">
                                <span class="panel-icon">
                                    <svg viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="1.7">
                                        <rect x="3" y="8" width="18"
                                              height="4" rx="1"/>
                                        <path d="M5 12v9h14v-9"/>
                                        <path d="M12 8v13"/>
                                        <path d="M12 8C3 8 6-2 12 8"/>
                                        <path d="M12 8C21 8 18-2 12 8"/>
                                    </svg>
                                </span>

                                <h2>Manfaat Beasiswa</h2>
                            </div>

                            <p>{{ $scholarship->benefits }}</p>
                        </div>

                    </div>

                    <aside class="registration-panel">

                        <div class="registration-heading">
                            <small>Batas pendaftaran</small>

                            <div class="deadline-date">
                                {{ $deadline->locale('id')->translatedFormat('d F Y') }}
                            </div>

                            <span class="deadline-count">
                                @if ($scholarship->status === 'closed' || $days < 0)
                                    Pendaftaran berakhir
                                @elseif ($scholarship->status === 'upcoming')
                                    Segera dibuka
                                @elseif ($days === 0)
                                    Hari terakhir pendaftaran!
                                @else
                                    Sisa {{ $days }} hari lagi!
                                @endif
                            </span>
                        </div>

                        <div class="registration-actions">

                            @if ($scholarship->status === 'open' && $days >= 0)
                                <a href="{{ $scholarship->registration_link }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="btn-register-scholarship">
                                    Daftar sekarang &#8599;
                                </a>
                            @elseif ($scholarship->status === 'closed' || $days < 0)
                                <p class="detail-notice">
                                    Pendaftaran sudah ditutup.
                                </p>
                            @else
                                <p class="detail-notice">
                                    Pendaftaran belum dibuka.
                                    Pantau terus informasinya, ya!
                                </p>
                            @endif

                            @auth
                                @if (Auth::user()->favorites()->where('scholarships.id', $scholarship->id)->exists())

                                    <form action="{{ route('favorites.destroy', $scholarship->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-unsave-scholarship">
                                            <svg viewBox="0 0 24 24"
                                                 fill="currentColor"
                                                 stroke="currentColor"
                                                 stroke-width="1.5">
                                                <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8Z"/>
                                            </svg>

                                            Hapus dari favorit
                                        </button>
                                    </form>

                                @else

                                    <form action="{{ route('favorites.store', $scholarship->id) }}"
                                          method="POST">
                                        @csrf

                                        <button type="submit" class="btn-save-scholarship">
                                            <svg viewBox="0 0 24 24"
                                                 fill="none"
                                                 stroke="currentColor"
                                                 stroke-width="1.7">
                                                <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8Z"/>
                                            </svg>

                                            Simpan ke favorit
                                        </button>
                                    </form>

                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn-save-scholarship">
                                    Masuk untuk menyimpan
                                </a>
                            @endauth

                            <p class="registration-note">
                                Proses pendaftaran dilakukan melalui website
                                penyelenggara, bukan melalui Beasify.
                            </p>

                        </div>

                    </aside>

                </div>

                <div class="application-tips">
                    <span class="tips-icon">
                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7">
                            <path d="M9 18h6"/>
                            <path d="M10 22h4"/>
                            <path d="M8 14a7 7 0 1 1 8 0c-1 1-1 2-1 2H9s0-1-1-2Z"/>
                        </svg>
                    </span>

                    <div>
                        <h3>Sebelum kamu mendaftar...</h3>

                        <p>
                            Pastikan kamu sudah membaca seluruh persyaratan
                            dan mengecek informasi terbaru dari penyelenggara.
                            Jangan lupa siapkan berkas yang dibutuhkan, ya!
                        </p>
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