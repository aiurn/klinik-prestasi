@extends('mahasiswa.layouts.main')

@section('title', 'Edit Postingan Rekrutmen')
@section('breadcrumb', 'Edit Postingan Rekrutmen')

@section('content')
@php
    // Kuota dianggap terpenuhi jika jumlah anggota yang diterima sudah
    // sama dengan atau lebih besar dari kuota yang ditetapkan.
    $quotaTerpenuhi = (int) $post->filled_quota >= (int) $post->quota;
    $requirements = old('requirements');

    if ($requirements === null) {
        $requirements = $post->roleRequirements->map(function ($requirement) {
            return [
                'role_requirement_id' => $requirement->role_requirement_id,
                'required_role' => $requirement->required_role,
                'required_skill' => $requirement->required_skill,
                'portfolio_requirement' => (int) $requirement->portfolio_requirement,
            ];
        })->values()->all();
    }
@endphp

<div class="page_content">

    <div class="mentoring_heading">
        <div>
            <h2>Edit Postingan Rekrutmen</h2>
            <p>Perbarui informasi rekrutmen dan posisi yang dibutuhkan dalam tim.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="mentoring_alert success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="mentoring_alert error">{{ session('error') }}</div>
    @endif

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

    <form action="{{ route('mahasiswa.posts.update', $post->post_id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mentoring_form_card">

            {{-- INFORMASI REKRUTMEN --}}
            <div class="mentoring_section_heading">
                <span class="mentoring_section_icon">
                    <i class="bx bx-edit"></i>
                </span>
                <div>
                    <h3>Informasi Rekrutmen</h3>
                    <p>Perbarui informasi dasar pembentukan tim.</p>
                </div>
            </div>

            <div class="mentoring_form_grid">

                <div class="mentoring_form_group full_width">
                    <label for="competition_id">Kompetisi <span>*</span></label>
                    <select name="competition_id" id="competition_id" required>
                        <option value="">Pilih kompetisi</option>
                        @foreach ($competitions as $competition)
                            <option value="{{ $competition->competition_id }}"
                                {{ old('competition_id', $post->competition_id) == $competition->competition_id ? 'selected' : '' }}>
                                {{ $competition->competition_name }} ({{ $competition->year }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mentoring_form_group">
                    <label for="quota">Jumlah Anggota Tambahan <span>*</span></label>

                    @if ($quotaTerpenuhi)
                        <input type="number" id="quota" value="{{ $post->quota }}" min="1" disabled>
                        <input type="hidden" name="quota" value="{{ $post->quota }}">
                        <small style="display:block;color:#b45309;font-size:12px;margin-top:6px;">
                            Kuota terkunci karena seluruh {{ $post->quota }} posisi sudah terisi oleh anggota yang diterima.
                        </small>
                    @else
                        <input type="number"
                               name="quota"
                               id="quota"
                               min="{{ max(1, (int) $post->filled_quota) }}"
                               value="{{ old('quota', $post->quota) }}"
                               required>
                        <small style="display:block;color:#999;font-size:12px;margin-top:6px;">
                            Kuota dapat diubah karena masih ada posisi yang belum terisi.
                            Jumlah anggota tambahan tidak termasuk kamu sebagai pembuat postingan sekaligus ketua tim.
                            Kuota tidak boleh lebih kecil daripada jumlah anggota yang sudah diterima ({{ $post->filled_quota }}).
                        </small>
                    @endif
                </div>

                <div class="mentoring_form_group">
                    <label for="deadline">Batas Pendaftaran <span>*</span></label>
                    <input type="date"
                           name="deadline"
                           id="deadline"
                           min="{{ date('Y-m-d') }}"
                           value="{{ old('deadline', optional($post->deadline)->format('Y-m-d') ?? $post->deadline) }}"
                           required>
                </div>

                <div class="mentoring_form_group full_width">
                    <label for="description">Deskripsi Rekrutmen</label>
                    <textarea name="description"
                              id="description"
                              rows="4"
                              placeholder="Jelaskan gambaran kompetisi, tujuan tim, dan informasi lainnya...">{{ old('description', $post->description) }}</textarea>
                </div>

            </div>

            <div class="mentoring_form_divider"></div>

            {{-- KEBUTUHAN POSISI --}}
            <div class="mentoring_section_heading">
                <span class="mentoring_section_icon">
                    <i class="bx bx-group"></i>
                </span>
                <div>
                    <h3>Posisi yang Dibutuhkan</h3>
                    <p>Edit posisi dan keterampilan yang dibutuhkan untuk setiap anggota tim.</p>
                </div>
            </div>

            @if ($quotaTerpenuhi)
                <p style="color:#b45309;font-size:13px;margin:0 0 12px;">
                    Kuota sudah terpenuhi. Detail posisi masih bisa diedit, tetapi jumlah posisi tidak dapat ditambah atau dikurangi.
                </p>
            @endif

            <div id="requirementsContainer">
                @foreach ($requirements as $index => $requirement)
                    <div class="requirement_card">
                        <div class="requirement_card_header">
                            <h4>Posisi {{ $index + 1 }}</h4>

                            @if (!$quotaTerpenuhi)
                                <button type="button" class="remove_requirement">Hapus</button>
                            @endif
                        </div>

                        @if (!empty($requirement['role_requirement_id']))
                            <input type="hidden"
                                   name="requirements[{{ $index }}][role_requirement_id]"
                                   value="{{ $requirement['role_requirement_id'] }}">
                        @endif

                        <div class="mentoring_form_grid">
                            <div class="mentoring_form_group">
                                <label>Nama Posisi <span>*</span></label>
                                <input type="text"
                                       name="requirements[{{ $index }}][required_role]"
                                       value="{{ $requirement['required_role'] ?? '' }}"
                                       placeholder="Contoh: Programmer"
                                       required>
                            </div>

                            <div class="mentoring_form_group">
                                <label>Keterampilan yang Dibutuhkan <span>*</span></label>
                                <input type="text"
                                       name="requirements[{{ $index }}][required_skill]"
                                       value="{{ $requirement['required_skill'] ?? '' }}"
                                       placeholder="Contoh: Python, Laravel"
                                       required>
                            </div>

                            <div class="mentoring_form_group full_width">
                                <label>Persyaratan Portofolio <span>*</span></label>
                                <select name="requirements[{{ $index }}][portfolio_requirement]" required>
                                    <option value="0" {{ (string) ($requirement['portfolio_requirement'] ?? 0) === '0' ? 'selected' : '' }}>Tidak wajib</option>
                                    <option value="1" {{ (string) ($requirement['portfolio_requirement'] ?? 0) === '1' ? 'selected' : '' }}>Wajib</option>
                                </select>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if (!$quotaTerpenuhi)
                <button type="button"
                        class="mentoring_submit_button"
                        id="addRequirement"
                        style="margin-top:15px;">
                    <i class="bx bx-plus"></i>
                    Tambah Posisi
                </button>
            @endif

            <p id="requirementInfo" style="margin-top:10px;"></p>

            <div class="mentoring_form_footer">
                <button type="submit" class="mentoring_submit_button">
                    <i class="bx bx-save"></i>
                    Simpan Perubahan
                </button>
            </div>

        </div>
    </form>

</div>

<style>
    .requirement_card {
        border:  1px solid #e5e7eb;
        border-radius: 12px;
        padding: 20px;
        margin-top: 15px;
    }

    .requirement_card_header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
    }

    .requirement_card_header h4 {
        margin: 0;
        font-size: 15px;
        font-weight: 600;
    }

    .remove_requirement {
        border: none;
        background: #fee2e2;
        color: #dc2626;
        border-radius: 8px;
        padding: 7px 12px;
        cursor: pointer;
    }

    #requirementInfo {
        color: #64748b;
        font-size: 13px;
    }

    #addRequirement:disabled {
        opacity: .5;
        cursor: not-allowed;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('requirementsContainer');
    const addButton = document.getElementById('addRequirement');
    const quotaInput = document.getElementById('quota');
    const info = document.getElementById('requirementInfo');

    // true jika semua posisi sudah diterima; pada kondisi ini kuota dan
    // jumlah kartu posisi dikunci, tetapi detail setiap posisi tetap bisa diedit.
    const quotaTerpenuhi = @json($quotaTerpenuhi);
    let requirementCount = container.querySelectorAll('.requirement_card').length;

    function updatePositionNumbers() {
        container.querySelectorAll('.requirement_card').forEach((card, index) => {
            card.querySelector('h4').textContent = `Posisi ${index + 1}`;
        });
    }

    function updateRequirementInfo() {
        const total = container.querySelectorAll('.requirement_card').length;
        const quota = Number(quotaInput ? quotaInput.value : {{ (int) $post->quota }}) || 0;

        info.textContent = `Jumlah posisi: ${total} dari ${quota} posisi yang dibutuhkan`;

        if (addButton) {
            addButton.disabled = total >= quota || quota < 1;
        }
    }

    if (addButton && !quotaTerpenuhi) {
        addButton.addEventListener('click', function () {
            const total = container.querySelectorAll('.requirement_card').length;
            const quota = Number(quotaInput.value);

            if (total >= quota || quota < 1) return;

            const index = requirementCount++;
            const card = document.createElement('div');
            card.className = 'requirement_card';

            card.innerHTML = `
                <div class="requirement_card_header">
                    <h4>Posisi ${total + 1}</h4>
                    <button type="button" class="remove_requirement">Hapus</button>
                </div>
                <div class="mentoring_form_grid">
                    <div class="mentoring_form_group">
                        <label>Nama Posisi <span>*</span></label>
                        <input type="text" name="requirements[${index}][required_role]"
                               placeholder="Contoh: UI/UX Designer" required>
                    </div>
                    <div class="mentoring_form_group">
                        <label>Keterampilan yang Dibutuhkan <span>*</span></label>
                        <input type="text" name="requirements[${index}][required_skill]"
                               placeholder="Contoh: Figma, UI Design" required>
                    </div>
                    <div class="mentoring_form_group full_width">
                        <label>Persyaratan Portofolio <span>*</span></label>
                        <select name="requirements[${index}][portfolio_requirement]" required>
                            <option value="0">Tidak wajib</option>
                            <option value="1">Wajib</option>
                        </select>
                    </div>
                </div>
            `;

            container.appendChild(card);
            updateRequirementInfo();
        });
    }

    if (!quotaTerpenuhi) {
        container.addEventListener('click', function (event) {
            if (event.target.classList.contains('remove_requirement')) {
                const cards = container.querySelectorAll('.requirement_card');

                if (cards.length <= 1) return;

                event.target.closest('.requirement_card').remove();
                updatePositionNumbers();
                updateRequirementInfo();
            }
        });

        if (quotaInput) {
            quotaInput.addEventListener('input', function () {
                const quota = Number(quotaInput.value);

                if (!quotaInput.value || quota < 1) {
                    updateRequirementInfo();
                    return;
                }

                // Jangan izinkan kuota lebih kecil dari jumlah anggota yang sudah diterima.
                const minimumQuota = {{ (int) $post->filled_quota }};
                if (quota < minimumQuota) {
                    quotaInput.setCustomValidity(
                        `Kuota minimal ${minimumQuota}, karena sudah ada ${minimumQuota} anggota yang diterima.`
                    );
                } else {
                    quotaInput.setCustomValidity('');
                }

                let cards = container.querySelectorAll('.requirement_card');

                while (cards.length > quota) {
                    cards[cards.length - 1].remove();
                    cards = container.querySelectorAll('.requirement_card');
                }

                updatePositionNumbers();
                updateRequirementInfo();
            });
        }
    }

    updatePositionNumbers();
    updateRequirementInfo();
});
</script>
@endsection
