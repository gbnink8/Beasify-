<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Beasiswa - Beasify</title>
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

                <a href="{{ route('scholarships.index') }}" class="active">
                    Beasiswa
                </a>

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

    <main>

        <section class="list-header">
            <div class="container">
                <h1>Daftar Beasiswa</h1>

                <p>
                    Setiap impian punya jalannya sendiri.
                    Yuk, temukan peluangmu di sini.
                </p>
            </div>
        </section>

        <section class="filter-section">
            <div class="container">

                <form action="{{ route('scholarships.index') }}"
                      method="GET" class="filter-box">

                    <div class="filter-group">
                        <label for="search">Cari beasiswa</label>

                        <input type="text"
                               id="search"
                               name="search"
                               placeholder="Cari beasiswa..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="filter-group">
                        <label for="category">Kategori</label>

                        <select name="category" id="category">
                            <option value="">Semua kategori</option>

                            @foreach (['Pemerintah', 'Swasta', 'Universitas', 'Lainnya'] as $category)
                                <option value="{{ $category }}"
                                    @selected(request('category') == $category)>
                                    {{ $category }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="education_level">Jenjang</label>

                        <select name="education_level" id="education_level">
                            <option value="">Semua jenjang</option>

                            @foreach (['SD', 'SMP', 'SMA/SMK', 'D1', 'D2', 'D3', 'D4', 'S1', 'S2', 'S3', 'Umum'] as $level)
                                <option value="{{ $level }}"
                                    @selected(request('education_level') == $level)>
                                    {{ $level }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="status">Status</label>

                        <select name="status" id="status">
                            <option value="">Semua status</option>

                            @foreach (['open', 'closed', 'upcoming'] as $status)
                                <option value="{{ $status }}"
                                    @selected(request('status') == $status)>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="btn-search">
                            Cari
                        </button>

                        <a href="{{ route('scholarships.index') }}"
                           class="btn-reset">
                            Reset
                        </a>
                    </div>

                </form>

            </div>
        </section>

        <section class="list-results">
            <div class="container">

                <p class="result-count">
                    {{ $scholarships->count() }} beasiswa ditemukan
                </p>

                <div class="scholarship-grid">

                    @forelse ($scholarships as $scholarship)

                        <div class="scholarship-card">

                            <div class="card-top">
                                <span class="status {{ $scholarship->status }}">
                                    ● {{ ucfirst($scholarship->status) }}
                                </span>
                            </div>

                            <h3>{{ $scholarship->name }}</h3>

                            <div class="provider">
                                <span class="provider-icon">
                                    {{ strtoupper(substr($scholarship->provider, 0, 1)) }}
                                </span>

                                <span>
                                    {{ $scholarship->provider }}
                                </span>
                            </div>

                            <div class="card-tags">
                                <span>{{ $scholarship->category }}</span>

                                <span>
                                    {{ implode(', ', array_map('trim', explode(',', $scholarship->education_level))) }}
                                </span>
                            </div>

                            <div class="card-deadline">
                                <span>
                                    Deadline:
                                    {{ date('d-m-Y', strtotime($scholarship->deadline)) }}
                                </span>

                                @php
                                    $deadline = \Carbon\Carbon::parse($scholarship->deadline)->startOfDay();
                                    $days = (int) today()->diffInDays($deadline, false);
                                @endphp

                                <span class="remaining-days">
                                    @if ($scholarship->status === 'closed' || $days < 0)
                                        Sudah berakhir
                                    @elseif ($scholarship->status === 'upcoming')
                                        Segera dibuka
                                    @elseif ($days === 0)
                                        Hari terakhir!
                                    @else
                                        Sisa {{ $days }} hari
                                    @endif
                                </span>
                            </div>

                            <a href="{{ route('scholarships.show', $scholarship->id) }}"
                               class="btn-detail">
                                Lihat detail &rarr;
                            </a>

                        </div>

                    @empty

                        <div class="empty-results">
                            <h3>Belum nemu beasiswa yang pas?</h3>

                            <p>
                                Coba gunakan kata kunci lain atau
                                ubah filter pencarianmu.
                            </p>

                            <a href="{{ route('scholarships.index') }}">
                                Lihat semua beasiswa
                            </a>
                        </div>

                    @endforelse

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