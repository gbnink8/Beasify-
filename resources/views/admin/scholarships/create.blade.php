<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Beasiswa - Beasify</title>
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

                    <h1>Tambah Beasiswa</h1>

                    <p>Lengkapi informasi beasiswa baru untuk dipublikasikan di Beasify.</p>
                </div>
            </header>

            <div class="admin-form-panel">

                <form action="{{ route('admin.scholarships.store') }}"
                      method="POST"
                      class="admin-scholarship-form">

                    @csrf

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