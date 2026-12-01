@extends('mahasiswa.layouts.main')

@section('title', 'Profil Saya')
@section('breadcrumb', 'Profil Saya')

@section('content')
<div class="page_content">

    <div class="mentoring_heading">
        <div>
            <h2>Profil Saya</h2>
            <p>Perbarui informasi akun dan data akademikmu agar tim lain mudah mengenalmu.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="mentoring_alert success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="mentoring_alert error">{{ session('error') }}</div>
    @endif

    {{-- RINGKASAN --}}
    <div class="mentoring_form_card">
        <div class="profile_summary">
            <div class="profile_avatar">{{ mb_substr($user->name, 0, 1) }}</div>
            <div>
                <h3>{{ $user->name }}</h3>
                <p>{{ '@' . $user->username }} &middot; {{ $user->email }}</p>

                @if ($profile)
                    <div class="profile_meta">
                        <span>{{ $profile->code }}</span>
                        @if ($profile->batch)
                            <span>Batch {{ $profile->batch->year ?? $profile->batch->batch_id }}</span>
                        @endif
                        @if ($profile->major)
                            <span>{{ $profile->major->name }}</span>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="mentoring_alert error">
            <strong>Periksa kembali isian berikut:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM PROFIL --}}
    <form action="{{ route('mahasiswa.profile.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mentoring_form_card">

            <div class="mentoring_section_heading">
                <span class="mentoring_section_icon"><i class="bx bx-user"></i></span>
                <div>
                    <h3>Informasi Akun</h3>
                    <p>Nama dan kontak yang tampil di aplikasi.</p>
                </div>
            </div>

            <div class="mentoring_form_grid">
                <div class="mentoring_form_group full_width">
                    <label for="name">Nama Lengkap <span>*</span></label>
                    <input type="text" id="name" name="name" maxlength="150" required
                           class="@error('name') is_invalid @enderror"
                           value="{{ old('name', $user->name) }}">
                    @error('name') <span class="field_error">{{ $message }}</span> @enderror
                </div>

                <div class="mentoring_form_group">
                    <label for="username">Username <span>*</span></label>
                    <input type="text" id="username" name="username" maxlength="50" required
                           class="@error('username') is_invalid @enderror"
                           value="{{ old('username', $user->username) }}">
                    @error('username') <span class="field_error">{{ $message }}</span> @enderror
                </div>

                <div class="mentoring_form_group">
                    <label for="email">Email <span>*</span></label>
                    <input type="email" id="email" name="email" maxlength="254" required
                           class="@error('email') is_invalid @enderror"
                           value="{{ old('email', $user->email) }}">
                    @error('email') <span class="field_error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="mentoring_form_divider"></div>

            <div class="mentoring_section_heading">
                <span class="mentoring_section_icon"><i class="bx bxs-graduation"></i></span>
                <div>
                    <h3>Data Akademik</h3>
                    <p>Digunakan saat kamu melamar atau membuka rekrutmen tim.</p>
                </div>
            </div>

            @if ($profile)
                <div class="mentoring_form_grid">
                    <div class="mentoring_form_group">
                        <label for="code">Kode Mahasiswa</label>
                        <input type="text" id="code" value="{{ $profile->code }}" readonly>
                        <small>Dibuat otomatis dan hanya dapat diubah admin.</small>
                    </div>

                    <div class="mentoring_form_group">
                        <label for="batch">Batch</label>
                        <input type="text" id="batch" readonly
                               value="{{ $profile->batch ? ($profile->batch->year ?? $profile->batch->batch_id) : '-' }}">
                        <small>Hanya dapat diubah admin.</small>
                    </div>

                    <div class="mentoring_form_group">
                        <label for="faculty_id">Fakultas <span>*</span></label>
                        <select id="faculty_id" name="faculty_id" required
                                class="@error('faculty_id') is_invalid @enderror">
                            <option value="">Pilih fakultas</option>
                            @foreach ($faculties as $faculty)
                                <option value="{{ $faculty->faculty_id }}"
                                    {{ old('faculty_id', $profile->faculty_id) == $faculty->faculty_id ? 'selected' : '' }}>
                                    {{ $faculty->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('faculty_id') <span class="field_error">{{ $message }}</span> @enderror
                    </div>

                    <div class="mentoring_form_group">
                        <label for="major_id">Program Studi <span>*</span></label>
                        <select id="major_id" name="major_id" required
                                class="@error('major_id') is_invalid @enderror"
                                data-selected="{{ old('major_id', $profile->major_id) }}">
                            <option value="">Pilih program studi</option>
                        </select>
                        @error('major_id') <span class="field_error">{{ $message }}</span> @enderror
                    </div>

                    <div class="mentoring_form_group full_width">
                        <label for="nim">NIM <span>*</span></label>
                        <input type="text" id="nim" name="nim" maxlength="20" required
                               class="@error('nim') is_invalid @enderror"
                               value="{{ old('nim', $profile->nim) }}">
                        @error('nim') <span class="field_error">{{ $message }}</span> @enderror
                    </div>

                    <div class="mentoring_form_group full_width">
                        <label for="portfolio">Portofolio</label>
                        <textarea id="portfolio" name="portfolio" rows="4" maxlength="2000"
                                  class="@error('portfolio') is_invalid @enderror"
                                  placeholder="Tautan portofolio (GitHub, Behance, Google Drive, dll.) atau ringkasan pengalaman lomba...">{{ old('portfolio', $profile->portfolio) }}</textarea>
                        @error('portfolio') <span class="field_error">{{ $message }}</span> @enderror
                    </div>
                </div>
            @else
                <p class="profile_hint">
                    Data akademikmu belum dibuat. Hubungi admin Klinik Prestasi
                    agar profil mahasiswamu didaftarkan.
                </p>
            @endif

            <div class="mentoring_form_footer">
                <button type="submit" class="mentoring_submit_button">
                    <i class="bx bx-save"></i> Simpan Perubahan
                </button>
            </div>
        </div>
    </form>

    {{-- FORM PASSWORD --}}
    <form action="{{ route('mahasiswa.profile.password') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mentoring_form_card">

            <div class="mentoring_section_heading">
                <span class="mentoring_section_icon"><i class="bx bx-lock-alt"></i></span>
                <div>
                    <h3>Ubah Password</h3>
                    <p>Minimal 8 karakter, mengandung huruf dan angka.</p>
                </div>
            </div>

            @if (session('success_password'))
                <div class="mentoring_alert success">{{ session('success_password') }}</div>
            @endif

            @if ($errors->password->any())
                <div class="mentoring_alert error">
                    <ul>
                        @foreach ($errors->password->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mentoring_form_grid">
                <div class="mentoring_form_group full_width">
                    <label for="current_password">Password Saat Ini <span>*</span></label>
                    <input type="password" id="current_password" name="current_password"
                           autocomplete="current-password" required>
                </div>

                <div class="mentoring_form_group">
                    <label for="password">Password Baru <span>*</span></label>
                    <input type="password" id="password" name="password"
                           autocomplete="new-password" required>
                </div>

                <div class="mentoring_form_group">
                    <label for="password_confirmation">Konfirmasi Password Baru <span>*</span></label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           autocomplete="new-password" required>
                </div>
            </div>

            <div class="mentoring_form_footer">
                <button type="submit" class="mentoring_submit_button">
                    <i class="bx bx-key"></i> Ubah Password
                </button>
            </div>
        </div>
    </form>

</div>
@endsection

@if ($profile)
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const majors = @json($majors);
    const faculty = document.getElementById('faculty_id');
    const major = document.getElementById('major_id');
    const selected = major.dataset.selected;

    // Menampilkan hanya prodi milik fakultas yang dipilih.
    function renderMajors(keepSelected) {
        const facultyId = faculty.value;
        major.innerHTML = '<option value="">Pilih program studi</option>';

        majors
            .filter(m => String(m.faculty_id) === facultyId)
            .forEach(m => {
                const option = new Option(m.name, m.major_id);
                if (keepSelected && String(m.major_id) === selected) {
                    option.selected = true;
                }
                major.add(option);
            });
    }

    faculty.addEventListener('change', () => renderMajors(false));
    renderMajors(true);
});
</script>
@endpush
@endif
