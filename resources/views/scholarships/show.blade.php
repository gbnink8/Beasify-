<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $scholarship->name }} - Beasify</title>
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

    <main class="detail-container">

        <a href="{{ route('scholarships.index') }}" class="back-link">
            &larr; Kembali ke Daftar Beasiswa
        </a>

        <div class="detail-header">
            <span class="status {{ $scholarship->status }}">
                {{ ucfirst($scholarship->status) }}
            </span>

            <h1>{{ $scholarship->name }}</h1>
            <p>{{ $scholarship->provider }}</p>
        </div>

        <div class="detail-layout">

            <div class="detail-content">
                <h2>Deskripsi Beasiswa</h2>
                <p>{{ $scholarship->description }}</p>

                <h2>Persyaratan</h2>
                <p>{{ $scholarship->requirements }}</p>

                <h2>Manfaat Beasiswa</h2>
                <p>{{ $scholarship->benefits }}</p>
            </div>

            <div class="detail-info">
                <h2>Informasi Beasiswa</h2>

                <p><strong>Kategori</strong></p>
                <p>{{ $scholarship->category }}</p>

                <p><strong>Jenjang Pendidikan</strong></p>
                <p>{{ $scholarship->education_level }}</p>

                <p><strong>Deadline Pendaftaran</strong></p>
                <p>{{ date('d-m-Y', strtotime($scholarship->deadline)) }}</p>

                <p><strong>Status Pendaftaran</strong></p>
                <p>{{ ucfirst($scholarship->status) }}</p>

                @if ($scholarship->status === 'open')
                    <a href="{{ $scholarship->registration_link }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn-detail">
                        Daftar Sekarang
                    </a>
                @elseif ($scholarship->status === 'closed')
                    <p class="registration-notice">
                        Pendaftaran sudah ditutup.
                    </p>
                @else
                    <p class="registration-notice">
                        Pendaftaran belum dibuka.
                    </p>
                @endif
            </div>

            @if (session('success'))
    <p class="success-message">
        {{ session('success') }}
    </p>
@endif

@auth
    @if (Auth::user()->favorites()->where('scholarships.id', $scholarship->id)->exists())
        <form action="{{ route('favorites.destroy', $scholarship->id) }}" method="POST">
            @csrf
            @method('DELETE')

            <button type="submit" class="btn-remove">
                Hapus dari Favorit
            </button>
        </form>
    @else
        <form action="{{ route('favorites.store', $scholarship->id) }}" method="POST">
            @csrf

            <button type="submit" class="btn-favorite">
                Simpan ke Favorit
            </button>
        </form>
    @endif
@else
    <a href="{{ route('login') }}" class="btn-favorite">
        Login untuk Menyimpan
    </a>
@endauth

        </div>
    </main>

    <footer>
        <div class="copyright">
            <p>&copy; 2026 Beasify. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>