<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Beasify</title>
    <link rel="stylesheet" href="{{ asset('css/beasify.css') }}">
</head>
<body class="beasify-admin">

    <div class="admin-layout">

        <aside class="admin-sidebar">

            <a href="{{ route('admin.dashboard') }}" class="admin-brand">
                Beasify<span>.</span>
            </a>

            <p class="admin-brand-desc">Admin Workspace</p>

            <div class="admin-sidebar-menu">

                <p class="admin-menu-label">MENU UTAMA</p>

                <a href="{{ route('admin.dashboard') }}" class="active">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7">
                        <rect x="3" y="3" width="7" height="7" rx="1"/>
                        <rect x="14" y="3" width="7" height="7" rx="1"/>
                        <rect x="3" y="14" width="7" height="7" rx="1"/>
                        <rect x="14" y="14" width="7" height="7" rx="1"/>
                    </svg>

                    Dashboard
                </a>

                <a href="{{ route('admin.scholarships.create') }}">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 8v8M8 12h8"/>
                    </svg>

                    Tambah beasiswa
                </a>

                <p class="admin-menu-label">LAINNYA</p>

                <a href="{{ route('home') }}">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7">
                        <circle cx="12" cy="12" r="9"/>
                        <ellipse cx="12" cy="12" rx="4" ry="9"/>
                        <path d="M3 12h18"/>
                    </svg>

                    Lihat website
                </a>

                <a href="{{ route('profile.edit') }}">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>
                    </svg>

                    Profil saya
                </a>

            </div>

            <div class="admin-sidebar-bottom">

                <div class="admin-sidebar-user">

                    <div class="admin-user-avatar">
                        {{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                    </div>

                    <div>
                        <strong>{{ Auth::user()->name }}</strong>
                        <small>Administrator</small>
                    </div>

                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="admin-logout">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.7">
                            <path d="M10 17l5-5-5-5M15 12H3"/>
                            <path d="M14 3h7v18h-7"/>
                        </svg>

                        Logout
                    </button>
                </form>

            </div>

        </aside>

        <main class="admin-main">

            <header class="admin-topbar">

                <div>
                    <span class="admin-eyebrow">ADMIN WORKSPACE</span>

                    <h1>Dashboard Admin</h1>

                    <p>
                        Selamat datang kembali, {{ Auth::user()->name }}!
                    </p>
                </div>

                <div class="admin-topbar-date">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7">
                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                        <path d="M7 3v4M17 3v4M3 10h18"/>
                    </svg>

                    {{ now()->locale('id')->translatedFormat('l, d F Y') }}
                </div>

            </header>

            @if (session('success'))
                <div class="detail-success" role="status">
                    {{ session('success') }}
                </div>
            @endif

            <section class="admin-stats">

                <article class="admin-stat">

                    <span class="admin-stat-icon stat-total">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.7">
                            <path d="M2 8l10-5 10 5-10 5L2 8Z"/>
                            <path d="M2 12l10 5 10-5"/>
                            <path d="M2 16l10 5 10-5"/>
                        </svg>
                    </span>

                    <p>Total Beasiswa</p>
                    <h2>{{ $total }}</h2>
                    <small>Seluruh data beasiswa</small>

                </article>

                <article class="admin-stat">

                    <span class="admin-stat-icon stat-open">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.7">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="m8 12 3 3 5-6"/>
                        </svg>
                    </span>

                    <p>Beasiswa Open</p>
                    <h2>{{ $open }}</h2>
                    <small>Pendaftaran dibuka</small>

                </article>

                <article class="admin-stat">

                    <span class="admin-stat-icon stat-closed">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.7">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="m9 9 6 6M15 9l-6 6"/>
                        </svg>
                    </span>

                    <p>Beasiswa Closed</p>
                    <h2>{{ $closed }}</h2>
                    <small>Pendaftaran ditutup</small>

                </article>

                <article class="admin-stat">

                    <span class="admin-stat-icon stat-upcoming">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.7">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 7v5l3 2"/>
                        </svg>
                    </span>

                    <p>Beasiswa Upcoming</p>
                    <h2>{{ $upcoming }}</h2>
                    <small>Segera dibuka</small>

                </article>

            </section>

            <section class="admin-data-panel">

                <div class="admin-data-heading">

                    <div>
                        <h2>Manajemen Beasiswa</h2>

                        <p>
                            Tambah, perbarui, dan kelola informasi
                            beasiswa di Beasify.
                        </p>
                    </div>

                    <a href="{{ route('admin.scholarships.create') }}"
                       class="admin-add">

                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2">
                            <path d="M12 5v14M5 12h14"/>
                        </svg>

                        Tambah Beasiswa
                    </a>

                </div>

                <div class="admin-table-toolbar">

                    <div class="admin-search">

                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.7">
                            <circle cx="10" cy="10" r="6"/>
                            <path d="m15 15 5 5"/>
                        </svg>

                        <input type="search"
                               id="admin-search-input"
                               placeholder="Cari nama beasiswa..."
                               aria-label="Cari beasiswa">

                    </div>

                    <select id="admin-status-filter"
                            class="admin-filter"
                            aria-label="Filter status">

                        <option value="">Semua status</option>
                        <option value="open">Open</option>
                        <option value="closed">Closed</option>
                        <option value="upcoming">Upcoming</option>

                    </select>

                </div>

                <div class="admin-table-wrapper">

                    <table class="admin-data-table">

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

                                <tr class="admin-data-row"
                                    data-name="{{ $scholarship->name }}"
                                    data-provider="{{ $scholarship->provider }}"
                                    data-status="{{ $scholarship->status }}">

                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        <div class="admin-scholarship-name">

                                            <span class="admin-provider-logo">
                                                {{ mb_strtoupper(mb_substr($scholarship->provider, 0, 1)) }}
                                            </span>

                                            <div>
                                                <strong>
                                                    {{ $scholarship->name }}
                                                </strong>

                                                <small>
                                                    {{ $scholarship->provider }}
                                                </small>
                                            </div>

                                        </div>
                                    </td>

                                    <td>{{ $scholarship->category }}</td>

                                    <td>{{ $scholarship->education_level }}</td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($scholarship->deadline)->format('d-m-Y') }}
                                    </td>

                                    <td>
                                        <span class="status {{ $scholarship->status }}">
                                            ● {{ ucfirst($scholarship->status) }}
                                        </span>
                                    </td>

                                    <td>

                                        <div class="admin-row-actions">

                                            <a href="{{ route('scholarships.show', $scholarship->id) }}"
                                               class="admin-action action-view"
                                               title="Lihat detail"
                                               aria-label="Lihat detail">

                                                <svg viewBox="0 0 24 24" fill="none"
                                                     stroke="currentColor" stroke-width="1.7">
                                                    <path d="M2 12S5.5 5 12 5s10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                                                    <circle cx="12" cy="12" r="3"/>
                                                </svg>

                                            </a>

                                            <a href="{{ route('admin.scholarships.edit', $scholarship->id) }}"
                                               class="admin-action action-edit"
                                               title="Edit beasiswa"
                                               aria-label="Edit beasiswa">

                                                <svg viewBox="0 0 24 24" fill="none"
                                                     stroke="currentColor" stroke-width="1.7">
                                                    <path d="m15 5 4 4M4 20l5-1L21 7l-4-4L5 15l-1 5Z"/>
                                                </svg>

                                            </a>

                                            <button type="button"
                                                    class="admin-action action-delete"
                                                    data-name="{{ $scholarship->name }}"
                                                    data-url="{{ route('admin.scholarships.destroy', $scholarship->id) }}"
                                                    title="Hapus beasiswa"
                                                    aria-label="Hapus beasiswa">

                                                <svg viewBox="0 0 24 24" fill="none"
                                                     stroke="currentColor" stroke-width="1.7">
                                                    <path d="M3 6h18M8 6V3h8v3"/>
                                                    <path d="M5 6l1 15h12l1-15"/>
                                                    <path d="M10 10v7M14 10v7"/>
                                                </svg>

                                            </button>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="admin-empty">
                                        Belum ada data beasiswa.
                                    </td>
                                </tr>

                            @endforelse

                            <tr id="admin-no-results" hidden>
                                <td colspan="7" class="admin-empty">
                                    Tidak ada beasiswa yang sesuai dengan pencarian.
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

                <div class="admin-table-footer">
                    Menampilkan
                    <strong id="admin-visible-count">{{ $scholarships->count() }}</strong>
                    dari {{ $scholarships->count() }} beasiswa
                </div>

            </section>

            <footer class="admin-footer">
                &copy; 2026 Beasify. Admin Workspace.
            </footer>

        </main>

    </div>

    <dialog id="admin-delete-modal"
            class="admin-modal"
            aria-labelledby="admin-delete-title">

        <div class="admin-modal-content">

            <div class="admin-modal-icon">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.7">
                    <path d="M3 6h18M8 6V3h8v3"/>
                    <path d="M5 6l1 15h12l1-15"/>
                    <path d="M10 10v7M14 10v7"/>
                </svg>
            </div>

            <h2 id="admin-delete-title">Hapus Beasiswa?</h2>

            <p>
                Kamu akan menghapus
                <strong id="admin-delete-name"></strong>
                secara permanen. Tindakan ini tidak dapat dibatalkan.
            </p>

            <form id="admin-delete-form" method="POST">

                @csrf
                @method('DELETE')

                <div class="admin-modal-actions">

                    <button type="button"
                            id="admin-cancel-delete"
                            class="admin-cancel">
                        Batal
                    </button>

                    <button type="submit" class="admin-confirm-delete">
                        Ya, hapus
                    </button>

                </div>

            </form>

        </div>

    </dialog>

    <script>
        const searchInput = document.getElementById('admin-search-input');
        const statusFilter = document.getElementById('admin-status-filter');
        const rows = document.querySelectorAll('.admin-data-row');
        const noResults = document.getElementById('admin-no-results');
        const visibleCount = document.getElementById('admin-visible-count');

        function filterScholarships() {
            const keyword = searchInput.value.trim().toLowerCase();
            const status = statusFilter.value;
            let count = 0;

            rows.forEach(row => {
                const name = row.dataset.name.toLowerCase();
                const provider = row.dataset.provider.toLowerCase();

                const matchesKeyword =
                    name.includes(keyword) || provider.includes(keyword);

                const matchesStatus =
                    status === '' || row.dataset.status === status;

                const visible = matchesKeyword && matchesStatus;

                row.hidden = !visible;

                if (visible) {
                    count++;
                }
            });

            visibleCount.textContent = count;
            noResults.hidden = count !== 0 || rows.length === 0;
        }

        searchInput.addEventListener('input', filterScholarships);
        statusFilter.addEventListener('change', filterScholarships);

        const deleteModal = document.getElementById('admin-delete-modal');
        const deleteForm = document.getElementById('admin-delete-form');
        const deleteName = document.getElementById('admin-delete-name');

        document.querySelectorAll('.action-delete').forEach(button => {
            button.addEventListener('click', () => {
                deleteName.textContent = button.dataset.name;
                deleteForm.action = button.dataset.url;
                deleteModal.showModal();
            });
        });

        document.getElementById('admin-cancel-delete')
            .addEventListener('click', () => {
                deleteModal.close();
            });
    </script>

</body>
</html>