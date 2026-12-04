<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Beasiswa - Beasify</title>
    <link rel="stylesheet" href="{{ asset('css/beasify.css') }}">
</head>
<body class="beasify-admin">

    <div class="admin-layout">

        @include('admin.scholarships.sidebar')

        <main class="admin-main">

            <a href="{{ route('admin.dashboard') }}" class="admin-back">
                &larr; Kembali ke Dashboard
            </a>

            <header class="admin-topbar">

                <div>
                    <span class="admin-eyebrow">MANAJEMEN BEASISWA</span>

                    <h1>Edit Beasiswa</h1>

                    <p>Perbarui informasi {{ $scholarship->name }}.</p>
                </div>

                <a href="{{ route('scholarships.show', $scholarship->id) }}"
                   class="admin-preview">

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7">
                        <path d="M2 12S5.5 5 12 5s10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>

                    Lihat Beasiswa

                </a>

            </header>

            <div class="admin-form-panel">

                <form action="{{ route('admin.scholarships.update', $scholarship->id) }}"
                      method="POST"
                      class="admin-scholarship-form">

                    @csrf
                    @method('PUT')

                    @include('admin.scholarships.form')

                </form>

            </div>

            <footer class="admin-footer">
                &copy; 2026 Beasify. Admin Workspace.
            </footer>

        </main>

    </div>

</body>
</html>