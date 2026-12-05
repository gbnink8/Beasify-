<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beasify - Temukan Peluangmu</title>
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
                <a href="{{ route('home') }}" class="active">Home</a>
                <a href="{{ route('scholarships.index') }}">Beasiswa</a>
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

    
        <section class="hero-home">
            <div class="container hero-inner">

                <div class="hero-content">
                    <span class="hero-label">
                        Langkah kecil, peluang besar
                    </span>

                    <h1>
                        Temukan beasiswa<br>
                        yang cocok<br>
                        <span>buat kamu.</span>
                    </h1>

                    <p class="hero-description">
                        Banyak kesempatan di luar sana.
                        Yuk, temukan beasiswa yang sesuai dengan
                        impian dan perjalanan pendidikanmu.
                    </p>

                    <form action="{{ route('scholarships.index') }}"
                          method="GET" class="hero-search">

                        <input type="text" name="search"
                               placeholder="Cari nama beasiswa atau penyelenggara...">

                        <button type="submit">Cari</button>
                    </form>

                    <div class="quick-filters">
                        <a href="{{ route('scholarships.index') }}"
                           class="active">
                            Semua
                        </a>

                        <a href="{{ route('scholarships.index', ['status' => 'open']) }}">
                            Masih dibuka
                        </a>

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

               
                <div class="hero-illustration">
                    <svg viewBox="0 0 450 400"
                         xmlns="http://www.w3.org/2000/svg"
                         role="img"
                         aria-label="Ilustrasi topi wisuda dan buku">

                        <defs>
                            <linearGradient id="gold"
                                            x1="0%" y1="0%"
                                            x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#FFF0BA"/>
                                <stop offset="100%" stop-color="#C69A43"/>
                            </linearGradient>

                            <radialGradient id="glow">
                                <stop offset="0%" stop-color="#46C7AD"
                                      stop-opacity="0.4"/>
                                <stop offset="100%" stop-color="#46C7AD"
                                      stop-opacity="0"/>
                            </radialGradient>
                        </defs>

                        <circle cx="225" cy="190" r="190"
                                fill="url(#glow)"/>

                        <circle cx="225" cy="190" r="150"
                                fill="none" stroke="#B9DAD4"
                                stroke-opacity="0.2"/>

                        <circle cx="225" cy="190" r="175"
                                fill="none" stroke="#B9DAD4"
                                stroke-opacity="0.1"/>

                        <ellipse cx="225" cy="340"
                                 rx="140" ry="15"
                                 fill="#061E1D" opacity="0.4"/>

                        <rect x="120" y="305" width="220" height="28"
                              rx="6" fill="url(#gold)"/>

                        <rect x="140" y="276" width="185" height="27"
                              rx="6" fill="#EAF7F4"/>

                        <rect x="110" y="247" width="205" height="27"
                              rx="6" fill="#0D9488"/>

                        <path d="M145 150 V210 Q225 250 305 210 V150"
                              fill="#092B29"
                              stroke="#B9DAD4"
                              stroke-opacity="0.4"/>

                        <path d="M60 140 L225 65 L390 140 L225 215 Z"
                              fill="url(#gold)"/>

                        <path d="M380 145 V230"
                              stroke="#EBC675" stroke-width="5"/>

                        <circle cx="380" cy="235" r="9"
                                fill="#EBC675"/>

                        <g stroke="#EBC675" stroke-width="3">
                            <path d="M75 65 H95 M85 55 V75"/>
                            <path d="M350 45 H370 M360 35 V55"/>
                            <path d="M50 245 H70 M60 235 V255"/>
                            <path d="M365 300 H385 M375 290 V310"/>
                        </g>
                    </svg>
                </div>

            </div>
        </section>

        
        <section class="scholarship-section">
            <div class="container">

                <div class="section-heading">
                    <h2>Peluang terbaru buat kamu</h2>
                    <p>
                        Siapa tahu, langkah besarmu dimulai dari sini.
                    </p>
                </div>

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

                                <span>{{ $scholarship->provider }}</span>
                            </div>

                            <div class="card-tags">
                                <span>{{ $scholarship->category }}</span>
                                <span>{{ $scholarship->education_level }}</span>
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
                        <p>Belum ada informasi beasiswa terbaru.</p>
                    @endforelse

                </div>

            </div>
        </section>

       
        <section class="cta-section">
            <div class="container">
                <div class="cta-box">

                    <div>
                        <h2>Belum nemu yang pas?</h2>
                        <p>
                            Simpan beasiswa incaranmu ke favorit
                            dan lihat kembali kapan pun kamu mau.
                        </p>
                    </div>

                    <a href="{{ route('scholarships.index') }}"
                       class="cta-button">
                        Mulai jelajahi &rarr;
                    </a>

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