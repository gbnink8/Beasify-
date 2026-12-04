<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Favorit Beasiswa - Beasify</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <nav>
    <h2>Beasify</h2>

    <div class="nav-menu">
        <a href="/">Home</a>
        <a href="{{ route('scholarships.index') }}">Beasiswa</a>
        <a href="{{ route('favorites.index') }}">Favorit</a>

        @if (Auth::user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}">Admin</a>
        @endif

        <a href="{{ route('profile.edit') }}">
            {{ Auth::user()->name }}
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout">
                Logout
            </button>
        </form>
    </div>
</nav>

    <main>
        <section class="page-header">
            <h1>Beasiswa Favorit</h1>
            <p>Lihat kembali beasiswa yang sudah kamu simpan.</p>
        </section>

        <section class="scholarship favorite-section">

            @if (session('success'))
                <p class="success-message">
                    {{ session('success') }}
                </p>
            @endif

            <p class="total-data">
                {{ $scholarships->count() }} beasiswa tersimpan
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

                        <form action="{{ route('favorites.destroy', $scholarship->id) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn-remove">
                                Hapus dari Favorit
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="empty-favorite">
                        <h3>Belum ada beasiswa favorit</h3>
                        <p>Simpan beasiswa yang menarik untukmu.</p>

                        <a href="{{ route('scholarships.index') }}" class="btn-detail">
                            Cari Beasiswa
                        </a>
                    </div>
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