<section>

    <div class="profile-card-heading">
        <span class="profile-card-icon">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.7">
                <rect x="4" y="10" width="16" height="11" rx="2"/>
                <path d="M8 10V6a4 4 0 0 1 8 0v4"/>
                <path d="M12 14v3"/>
            </svg>
        </span>

        <div>
            <h2>Ubah Password</h2>

            <p>
                Gunakan password yang kuat untuk menjaga
                keamanan akunmu.
            </p>
        </div>
    </div>

    <form method="POST"
          action="{{ route('password.update') }}"
          class="profile-form">

        @csrf
        @method('PUT')

        <div class="profile-field">
            <label for="update_password_current_password">
                Password saat ini
            </label>

            <input type="password"
                   id="update_password_current_password"
                   name="current_password"
                   autocomplete="current-password"
                   placeholder="Masukkan password saat ini"
                   required>

            @error('current_password', 'updatePassword')
                <p class="profile-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="profile-field">
            <label for="update_password_password">
                Password baru
            </label>

            <input type="password"
                   id="update_password_password"
                   name="password"
                   autocomplete="new-password"
                   placeholder="Masukkan password baru"
                   minlength="8"
                   required>

            @error('password', 'updatePassword')
                <p class="profile-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="profile-field">
            <label for="update_password_password_confirmation">
                Konfirmasi password baru
            </label>

            <input type="password"
                   id="update_password_password_confirmation"
                   name="password_confirmation"
                   autocomplete="new-password"
                   placeholder="Masukkan ulang password baru"
                   minlength="8"
                   required>

            @error('password_confirmation', 'updatePassword')
                <p class="profile-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="profile-form-actions">

            <button type="submit" class="profile-save">
                Perbarui password
            </button>

            @if (session('status') === 'password-updated')
                <p class="profile-success" role="status">
                    Password berhasil diperbarui.
                </p>
            @endif

        </div>

    </form>

</section>