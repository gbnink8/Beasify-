<x-guest-layout>
    <h2 class="auth-title">Daftar Akun</h2>
    <p class="auth-desc">Buat akun untuk mulai menggunakan Beasify.</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group">
            <label for="name">Nama Lengkap</label>
            <input type="text" id="name" name="name"
                value="{{ old('name') }}"
                placeholder="Masukkan nama lengkap" required autofocus>

            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                value="{{ old('email') }}"
                placeholder="Masukkan email" required>

            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                placeholder="Minimal 8 karakter" required>

            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Password</label>
            <input type="password" id="password_confirmation"
                name="password_confirmation"
                placeholder="Masukkan ulang password" required>

            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <button type="submit" class="btn-auth">Daftar</button>

        <p class="auth-bottom">
            Sudah punya akun?
            <a href="{{ route('login') }}">Masuk di sini</a>
        </p>
    </form>
</x-guest-layout>