@if ($errors->any())
    <div class="error-message">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-group">
    <label>Nama Beasiswa</label>
    <input type="text" name="name"
           value="{{ old('name', $scholarship->name ?? '') }}"
           required>
</div>

<div class="form-group">
    <label>Penyelenggara</label>
    <input type="text" name="provider"
           value="{{ old('provider', $scholarship->provider ?? '') }}"
           required>
</div>

<div class="form-row">
    <div class="form-group">
        <label>Kategori</label>
        <select name="category" required>
            <option value="">Pilih Kategori</option>

            @foreach (['Pemerintah', 'Swasta', 'Universitas', 'Lainnya'] as $category)
                <option value="{{ $category }}"
                    {{ old('category', $scholarship->category ?? '') == $category ? 'selected' : '' }}>
                    {{ $category }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Jenjang Pendidikan</label>
        <select name="education_level" required>
            <option value="">Pilih Jenjang</option>

            @foreach (['SMA/SMK', 'D3', 'D4', 'S1', 'S2', 'S3'] as $level)
                <option value="{{ $level }}"
                    {{ old('education_level', $scholarship->education_level ?? '') == $level ? 'selected' : '' }}>
                    {{ $level }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="form-group">
    <label>Deskripsi Beasiswa</label>
    <textarea name="description" rows="4" required>{{ old('description', $scholarship->description ?? '') }}</textarea>
</div>

<div class="form-group">
    <label>Persyaratan</label>
    <textarea name="requirements" rows="5" required>{{ old('requirements', $scholarship->requirements ?? '') }}</textarea>
</div>

<div class="form-group">
    <label>Manfaat Beasiswa</label>
    <textarea name="benefits" rows="4" required>{{ old('benefits', $scholarship->benefits ?? '') }}</textarea>
</div>

<div class="form-row">
    <div class="form-group">
        <label>Deadline Pendaftaran</label>
        <input type="date" name="deadline"
               value="{{ old('deadline', $scholarship->deadline ?? '') }}"
               required>
    </div>

    <div class="form-group">
        <label>Status Pendaftaran</label>
        <select name="status" required>
            @foreach (['open', 'closed', 'upcoming'] as $status)
                <option value="{{ $status }}"
                    {{ old('status', $scholarship->status ?? 'open') == $status ? 'selected' : '' }}>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="form-group">
    <label>Link Pendaftaran Resmi</label>
    <input type="url" name="registration_link"
           placeholder="https://..."
           value="{{ old('registration_link', $scholarship->registration_link ?? '') }}"
           required>
</div>

<div class="form-actions">
    <a href="{{ route('admin.dashboard') }}" class="btn-cancel">
        Batal
    </a>

    <button type="submit" class="btn-save">
        Simpan Beasiswa
    </button>
</div>