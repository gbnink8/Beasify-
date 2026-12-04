<section>

    <div class="profile-card-heading">
        <span class="profile-card-icon profile-danger-icon">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.7">
                <path d="M3 6h18"/>
                <path d="M8 6V3h8v3"/>
                <path d="M5 6l1 15h12l1-15"/>
                <path d="M10 10v7M14 10v7"/>
            </svg>
        </span>

        <div>
            <h2 class="profile-danger-title">Hapus Akun</h2>

            <p>
                Akun dan data yang terkait akan dihapus secara
                permanen. Tindakan ini tidak dapat dibatalkan.
            </p>
        </div>
    </div>

    <button type="button"
            class="profile-delete"
            onclick="document.getElementById('delete-account-modal').showModal()">
        Hapus akun
    </button>

    <dialog id="delete-account-modal"
            class="profile-modal"
            aria-labelledby="delete-account-title">

        <div class="profile-modal-content">

            <div class="profile-modal-icon">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.7">
                    <path d="M12 3L2 21h20L12 3Z"/>
                    <path d="M12 9v5"/>
                    <circle cx="12" cy="17.5" r=".5"/>
                </svg>
            </div>

            <h2 id="delete-account-title">
                Yakin ingin menghapus akun?
            </h2>

            <p>
                Seluruh data akunmu akan dihapus secara permanen.
                Masukkan password untuk mengonfirmasi penghapusan.
            </p>

            <form method="POST"
                  action="{{ route('profile.destroy') }}"
                  class="profile-form">

                @csrf
                @method('DELETE')

                <div class="profile-field">
                    <label for="delete_account_password">
                        Password
                    </label>

                    <input type="password"
                           id="delete_account_password"
                           name="password"
                           placeholder="Masukkan password akunmu"
                           autocomplete="current-password"
                           required>

                    @error('password', 'userDeletion')
                        <p class="profile-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="profile-modal-actions">

                    <button type="button"
                            class="profile-cancel"
                            onclick="document.getElementById('delete-account-modal').close()">
                        Batal
                    </button>

                    <button type="submit"
                            class="profile-delete-confirm">
                        Hapus akun
                    </button>

                </div>

            </form>

        </div>

    </dialog>

    @if ($errors->userDeletion->isNotEmpty())
        <script>
            document.getElementById('delete-account-modal').showModal();
        </script>
    @endif

    <script>
        const deleteModal = document.getElementById('delete-account-modal');

        deleteModal.addEventListener('close', () => {
            document.getElementById('delete_account_password').value = '';
        });
    </script>

</section>