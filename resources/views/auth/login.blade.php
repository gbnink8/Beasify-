<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Beasify</title>
    <link rel="stylesheet" href="{{ asset('css/beasify.css') }}">
</head>
<body class="beasify-auth">

    <main class="auth-layout">

        <section class="auth-brand-panel">
            <a href="{{ route('home') }}" class="auth-brand">
                Beasify<span>.</span>
            </a>

            <div class="auth-brand-content">

                <div class="auth-illustration">
                    <svg viewBox="0 0 240 180" fill="none">
                        <circle cx="120" cy="85" r="75" fill="#205C54"/>
                        <circle cx="120" cy="85" r="63"
                                stroke="#EBC675" stroke-opacity=".25"/>

                        <path d="M30 65L120 25L210 65L120 105Z"
                              fill="#EBC675"/>

                        <path d="M65 86V122Q120 155 175 122V86L120 112Z"
                              fill="#B58B42"/>

                        <path d="M120 65L195 73V125"
                              stroke="#F8E4AE" stroke-width="3"/>

                        <path d="M195 121L188 140H202Z"
                              fill="#EBC675"/>

                        <path d="M30 25V39M23 32H37
                                 M210 20V34M203 27H217
                                 M220 125V139M213 132H227
                                 M25 130V144M18 137H32"
                              stroke="#EBC675" stroke-width="2"/>
                    </svg>
                </div>

                <h1>
                    Kesempatan besar dimulai dari
                    <span>langkah kecil.</span>
                </h1>

                <p>
                    Temukan peluang beasiswa dan wujudkan
                    pendidikan impianmu bersama Beasify.
                </p>

            </div>

            <p class="auth-copyright">
                &copy; 2026 Beasify. All rights reserved.
            </p>
        </section>

        <section class="auth-form-panel">

            <div class="auth-form-wrapper">

                <a href="{{ route('home') }}" class="auth-back">
                    &larr; Kembali ke Home
                </a>

                <div class="auth-heading">
                    <h2>Selamat datang kembali!</h2>

                    <p>
                        Masuk untuk melanjutkan perjalananmu
                        menemukan beasiswa impian.
                    </p>
                </div>

                @if (session('status'))
                    <div class="auth-success" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST"
                      action="{{ route('login') }}"
                      class="auth-form">

                    @csrf

                    <div class="auth-field">
                        <label for="email">Email</label>

                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="Masukkan email kamu"
                               autocomplete="username"
                               required autofocus>

                        @error('email')
                            <p class="auth-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="auth-field">
                        <label for="password">Password</label>

                        <div class="auth-password">
                            <input type="password"
                                   id="password"
                                   name="password"
                                   placeholder="Masukkan password"
                                   autocomplete="current-password"
                                   required>

                            <button type="button"
                                    class="auth-toggle-password"
                                    data-target="password"
                                    aria-label="Tampilkan password"
                                    aria-pressed="false">

                                <svg viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.7">
                                    <path d="M2 12S5.5 5 12 5s10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>

                            </button>
                        </div>

                        @error('password')
                            <p class="auth-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="auth-options">

                        <label class="auth-remember">
                            <input type="checkbox"
                                   name="remember"
                                   id="remember_me"
                                   @checked(old('remember'))>

                            <span>Ingat saya</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}">
                                Lupa password?
                            </a>
                        @endif

                    </div>

                    <button type="submit" class="auth-submit">
                        Masuk &rarr;
                    </button>

                </form>

                <p class="auth-switch">
                    Belum punya akun?

                    <a href="{{ route('register') }}">
                        Daftar sekarang
                    </a>
                </p>

            </div>

        </section>

    </main>

    <script>
        document.querySelectorAll('.auth-toggle-password').forEach(button => {
            button.addEventListener('click', () => {
                const input = document.getElementById(button.dataset.target);
                const visible = input.type === 'password';

                input.type = visible ? 'text' : 'password';

                button.classList.toggle('is-visible', visible);
                button.setAttribute('aria-pressed', String(visible));

                button.setAttribute(
                    'aria-label',
                    visible ? 'Sembunyikan password' : 'Tampilkan password'
                );
            });
        });
    </script>

</body>
</html>