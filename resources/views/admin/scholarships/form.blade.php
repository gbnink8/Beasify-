@if ($errors->any())
    <div class="admin-form-errors" role="alert">
        <strong>Informasi belum lengkap atau belum sesuai.</strong>

        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<section class="admin-form-section">

    <div class="admin-form-heading">
        <span class="admin-form-icon">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.7">
                <rect x="4" y="3" width="16" height="18" rx="2"/>
                <path d="M8 8h8M8 12h8M8 16h5"/>
            </svg>
        </span>

        <div>
            <h2>Informasi Umum</h2>
            <p>Informasi dasar mengenai program beasiswa.</p>
        </div>
    </div>

    <div class="admin-form-grid">

        <div class="admin-field">
            <label for="name">Nama Beasiswa <span>*</span></label>

            <input type="text"
                   id="name"
                   name="name"
                   placeholder="Contoh: Beasiswa Prestasi Nusantara"
                   value="{{ old('name', $scholarship->name ?? '') }}"
                   required>

            @error('name')
                <small class="admin-field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="admin-field">
            <label for="provider">Penyelenggara <span>*</span></label>

            <input type="text"
                   id="provider"
                   name="provider"
                   placeholder="Nama lembaga atau instansi"
                   value="{{ old('provider', $scholarship->provider ?? '') }}"
                   required>

            @error('provider')
                <small class="admin-field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="admin-field admin-field-full">
            <label for="category">Kategori <span>*</span></label>

            <select id="category" name="category" required>
                <option value="">Pilih kategori</option>

                @foreach (['Pemerintah', 'Swasta', 'Universitas', 'Lainnya'] as $category)
                    <option value="{{ $category }}"
                        @selected(old('category', $scholarship->category ?? '') == $category)>
                        {{ $category }}
                    </option>
                @endforeach
            </select>

            @error('category')
                <small class="admin-field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="admin-field admin-field-full">
            <label>Jenjang Pendidikan <span>*</span></label>

            <small class="admin-field-hint">
                Pilih satu atau beberapa jenjang yang dapat mendaftar.
            </small>

            @php
                $selectedLevels = old(
                    'education_level',
                    session()->hasOldInput()
                        ? []
                        : array_map('trim', explode(',', $scholarship->education_level ?? ''))
                );

                $levels = [
                    'SD', 'SMP', 'SMA/SMK',
                    'D1', 'D2', 'D3', 'D4',
                    'S1', 'S2', 'S3', 'Umum'
                ];
            @endphp

            <div class="admin-level-options">

                @foreach ($levels as $level)
                    <label class="admin-level-option">
                        <input type="checkbox"
                               name="education_level[]"
                               value="{{ $level }}"
                               @checked(in_array($level, (array) $selectedLevels))>

                        <span>{{ $level }}</span>
                    </label>
                @endforeach

            </div>

            @error('education_level')
                <small class="admin-field-error">{{ $message }}</small>
            @enderror

            @error('education_level.*')
                <small class="admin-field-error">{{ $message }}</small>
            @enderror
        </div>

    </div>

</section>

<section class="admin-form-section">

    <div class="admin-form-heading">
        <span class="admin-form-icon">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.7">
                <path d="M12 5v15"/>
                <path d="M12 5C8 2 4 3 2 4v15c4-2 7-1 10 1"/>
                <path d="M12 5c4-3 8-2 10-1v15c-4-2-7-1-10 1"/>
            </svg>
        </span>

        <div>
            <h2>Detail Beasiswa</h2>
            <p>Jelaskan program, persyaratan, dan manfaat beasiswa.</p>
        </div>
    </div>

    <div class="admin-form-grid">

        <div class="admin-field admin-field-full">
            <label for="description">
                Deskripsi Beasiswa <span>*</span>
            </label>

            <textarea id="description"
                      name="description"
                      rows="4"
                      placeholder="Tuliskan gambaran umum dan tujuan program beasiswa..."
                      required>{{ old('description', $scholarship->description ?? '') }}</textarea>

            @error('description')
                <small class="admin-field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="admin-field">
            <label for="requirements">
                Persyaratan <span>*</span>
            </label>

            <textarea id="requirements"
                      name="requirements"
                      rows="6"
                      placeholder="1. Mahasiswa aktif&#10;2. Memenuhi persyaratan akademik&#10;3. Melengkapi dokumen pendaftaran"
                      required>{{ old('requirements', $scholarship->requirements ?? '') }}</textarea>

            @error('requirements')
                <small class="admin-field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="admin-field">
            <label for="benefits">
                Manfaat Beasiswa <span>*</span>
            </label>

            <textarea id="benefits"
                      name="benefits"
                      rows="6"
                      placeholder="1. Bantuan biaya pendidikan&#10;2. Program pengembangan diri&#10;3. Kesempatan mentoring"
                      required>{{ old('benefits', $scholarship->benefits ?? '') }}</textarea>

            @error('benefits')
                <small class="admin-field-error">{{ $message }}</small>
            @enderror
        </div>

    </div>

    <p class="admin-form-hint">
        Gunakan baris baru untuk setiap poin agar informasi mudah dibaca.
    </p>

</section>

<section class="admin-form-section">

    <div class="admin-form-heading">
        <span class="admin-form-icon">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.7">
                <rect x="3" y="5" width="18" height="16" rx="2"/>
                <path d="M7 3v4M17 3v4M3 10h18"/>
                <path d="m8 15 3 3 5-5"/>
            </svg>
        </span>

        <div>
            <h2>Informasi Pendaftaran</h2>
            <p>Atur batas waktu, status, dan link resmi pendaftaran.</p>
        </div>
    </div>

    <div class="admin-form-grid">

        <div class="admin-field">
            <label for="deadline">
                Deadline Pendaftaran <span>*</span>
            </label>

            <input type="date"
                   id="deadline"
                   name="deadline"
                   value="{{ old('deadline', isset($scholarship) && $scholarship->deadline ? \Carbon\Carbon::parse($scholarship->deadline)->format('Y-m-d') : '') }}"
                   required>

            @error('deadline')
                <small class="admin-field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="admin-field">
            <label for="status">
                Status Pendaftaran <span>*</span>
            </label>

            <select id="status" name="status" required>

                @foreach ([
                    'open' => 'Open - Sedang dibuka',
                    'closed' => 'Closed - Sudah ditutup',
                    'upcoming' => 'Upcoming - Segera dibuka'
                ] as $status => $label)

                    <option value="{{ $status }}"
                        @selected(old('status', $scholarship->status ?? 'open') == $status)>
                        {{ $label }}
                    </option>

                @endforeach

            </select>

            @error('status')
                <small class="admin-field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="admin-field admin-field-full">
            <label for="registration_link">
                Link Pendaftaran Resmi <span>*</span>
            </label>

            <input type="url"
                   id="registration_link"
                   name="registration_link"
                   placeholder="https://..."
                   value="{{ old('registration_link', $scholarship->registration_link ?? '') }}"
                   required>

            <small class="admin-field-hint">
                Pastikan link mengarah ke website resmi penyelenggara beasiswa.
            </small>

            @error('registration_link')
                <small class="admin-field-error">{{ $message }}</small>
            @enderror
        </div>

    </div>

</section>

<div class="admin-form-bottom">

    <p class="admin-required-note">
        <span>*</span> Semua kolom wajib diisi.
    </p>

    <div class="admin-form-buttons">

        <a href="{{ route('admin.dashboard') }}"
           class="admin-form-cancel">
            Batal
        </a>

        <button type="submit" class="admin-form-save">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.7">
                <path d="M5 3h12l4 4v14H3V3h2Z"/>
                <path d="M7 3v6h10V3M7 21v-8h10v8"/>
            </svg>

            {{ isset($scholarship) && $scholarship->exists
                ? 'Simpan Perubahan'
                : 'Simpan Beasiswa' }}
        </button>

    </div>

</div>