<section>

    <div class="profile-card-heading">
        <span class="profile-card-icon">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.7">
                <circle cx="12" cy="8" r="4"/>
                <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>
            </svg>
        </span>

        <div>
            <h2>Informasi Profil</h2>

            <p>Perbarui nama dan alamat email akunmu.</p>
        </div>
    </div>

    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
        <form id="send-verification"
              method="POST"
              action="{{ route('verification.send') }}">
            @csrf
        </form>
    @endif

    <form method="POST"
          action="{{ route('profile.update') }}"
          class="profile-form">

        @csrf
        @method('PATCH')

        <div class="profile-field">
            <label for="name">Nama lengkap</label>

            <input type="text"
                   id="name"
                   name="name"
                   value="{{ old('name', $user->name) }}"
                   autocomplete="name"
                   placeholder="Masukkan nama lengkap"
                   required>

            @error('name')
                <p class="profile-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="profile-field">
            <label for="email">Email</label>

            <input type="email"
                   id="email"
                   name="email"
                   value="{{ old('email', $user->email) }}"
                   autocomplete="username"
                   placeholder="Masukkan email"
                   required>

            @error('email')
                <p class="profile-error">{{ $message }}</p>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())

                <div class="profile-verification">
                    <p>Alamat email kamu belum terverifikasi.</p>

                    <button type="submit"
                            form="send-verification"
                            class="profile-text-button">
                        Kirim ulang email verifikasi
                    </button>
                </div>

                @if (session('status') === 'verification-link-sent')
                    <p class="profile-success">
                        Link verifikasi baru telah dikirim ke email kamu.
                    </p>
                @endif

            @endif
        </div>

        <div class="profile-form-actions">

            <button type="submit" class="profile-save">
                Simpan perubahan
            </button>

            @if (session('status') === 'profile-updated')
                <p class="profile-success" role="status">
                    Profil berhasil diperbarui.
                </p>
            @endif

        </div>

    </form>

</section>