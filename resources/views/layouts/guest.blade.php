<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Beasify</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body class="auth-body">
    <div class="auth-container">
        <div class="auth-logo">
            <a href="/">
                <x-application-logo />
            </a>

            <p>Temukan beasiswa impianmu bersama Beasify.</p>
        </div>

        <div class="auth-card">
            {{ $slot }}
        </div>

        <a href="/" class="back-home">
            Kembali ke Beranda
        </a>
    </div>
</body>
</html>