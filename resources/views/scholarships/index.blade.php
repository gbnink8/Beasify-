<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Beasiswa - Beasify</title>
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
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-login">Login</a>
            @endauth
            @if (Auth::user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}">Admin</a>
            @endif
        </div>
    </nav>

    <main>
        <section class="page-header">
            <h1>Daftar Beasiswa</h1>
            <p>Temukan informasi beasiswa yang sesuai dengan kebutuhanmu.</p>
        </section>

        <section class="scholarship">

        <form action="{{ route('scholarships.index') }}"
      method="GET" class="filter-form">

    <div class="filter-search">
        <label>Cari Beasiswa</label>

        <input type="text" name="search"
               placeholder="Masukkan nama beasiswa..."
               value="{{ request('search') }}">
    </div>

    <div class="filter-group">
        <label>Kategori</label>

        <select name="category">
            <option value="">Semua Kategori</option>

            @foreach (['Pemerintah', 'Swasta', 'Universitas', 'Lainnya'] as $category)
                <option value="{{ $category }}"
                    {{ request('category') == $category ? 'selected' : '' }}>
                    {{ $category }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="filter-group">
        <label>Jenjang</label>

        <select name="education_level">
            <option value="">Semua Jenjang</option>

            @foreach (['SMA/SMK', 'D3', 'D4', 'S1', 'S2', 'S3'] as $level)
                <option value="{{ $level }}"
                    {{ request('education_level') == $level ? 'selected' : '' }}>
                    {{ $level }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="filter-group">
        <label>Status</label>

        <select name="status">
            <option value="">Semua Status</option>

            @foreach (['open', 'closed', 'upcoming'] as $status)
                <option value="{{ $status }}"
                    {{ request('status') == $status ? 'selected' : '' }}>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="filter-buttons">
        <button type="submit" class="btn-filter">
            Cari
        </button>

        <a href="{{ route('scholarships.index') }}"
           class="btn-reset">
            Reset
        </a>
    </div>

</form>

            <p class="total-data">
                {{ $scholarships->count() }} beasiswa ditemukan
            </p>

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
                    <p>Tidak ada beasiswa yang sesuai dengan pencarian.</p>
                @endforelse
            </div>

        </section>
    </main>

    <footer>
        <div class="copyright">
            <p>&copy; 2026 Beasify. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>