<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Beasify</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <nav>
        <h2>Beasify Admin</h2>

        <div class="nav-menu">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('home') }}">Lihat Website</a>

            <span>{{ Auth::user()->name }}</span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <main class="admin-container">

        @if (session('success'))
            <p class="success-message">
                {{ session('success') }}
            </p>
        @endif

        <div class="admin-header">
            <h1>Dashboard Admin</h1>
            <p>Selamat datang, {{ Auth::user()->name }}!</p>
        </div>

        <div class="stats-container">
            <div class="stat-card">
                <p>Total Beasiswa</p>
                <h2>{{ $total }}</h2>
            </div>

            <div class="stat-card">
                <p>Beasiswa Open</p>
                <h2>{{ $open }}</h2>
            </div>

            <div class="stat-card">
                <p>Beasiswa Closed</p>
                <h2>{{ $closed }}</h2>
            </div>

            <div class="stat-card">
                <p>Beasiswa Upcoming</p>
                <h2>{{ $upcoming }}</h2>
            </div>
        </div>

        <section class="admin-section">
            <div class="admin-section-header">
                <h2>Manajemen Beasiswa</h2>

                <a href="{{ route('admin.scholarships.create') }}" class="btn-add">
                    + Tambah Beasiswa
                </a>
            </div>

            <div class="table-container">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Beasiswa</th>
                            <th>Kategori</th>
                            <th>Jenjang</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($scholarships as $scholarship)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $scholarship->name }}</td>
                                <td>{{ $scholarship->category }}</td>
                                <td>{{ $scholarship->education_level }}</td>
                                <td>{{ date('d-m-Y', strtotime($scholarship->deadline)) }}</td>

                                <td>
                                    <span class="status {{ $scholarship->status }}">
                                        {{ ucfirst($scholarship->status) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="table-actions">
                                        <a href="{{ route('scholarships.show', $scholarship->id) }}" class="btn-view">
                                            Detail
                                        </a>

                                        <a href="{{ route('admin.scholarships.edit', $scholarship->id) }}" class="btn-edit">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.scholarships.destroy', $scholarship->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus beasiswa ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn-delete">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    Belum ada data beasiswa.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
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