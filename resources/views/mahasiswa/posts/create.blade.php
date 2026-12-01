
@extends('mahasiswa.layouts.main')

@section('title', 'Buat Postingan Rekrutmen')
@section('breadcrumb', 'Buat Postingan Rekrutmen')

@section('content')
<div class="page_content">

    <div class="mentoring_heading">
        <div>
            <h2>Buat Postingan Rekrutmen</h2>
            <p>
                Buka kesempatan bagi mahasiswa lain untuk bergabung
                dan membentuk tim kompetisi bersama.
            </p>
        </div>
    </div>

    @if (session('success'))
        <div class="mentoring_alert success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mentoring_alert error">
            {{ session('error') }}
        </div>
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

    <form action="{{ route('mahasiswa.posts.store') }}" method="POST">
        @csrf

        <div class="mentoring_form_card">

            {{-- INFORMASI REKRUTMEN --}}
            <div class="mentoring_section_heading">
                <span class="mentoring_section_icon">
                    <i class="bx bx-edit"></i>
                </span>
                <div>
                    <h3>Informasi Rekrutmen</h3>
                    <p>Lengkapi informasi dasar pembentukan tim.</p>
                </div>
            </div>

            <div class="mentoring_form_grid">

                <div class="mentoring_form_group full_width">
                    <label for="competition_id">
                        Kompetisi <span>*</span>
                    </label>

                    <select name="competition_id" id="competition_id" required>
                        <option value="">Pilih kompetisi</option>

                        @foreach ($competitions as $competition)
                            <option value="{{ $competition->competition_id }}"
                                {{ old('competition_id') == $competition->competition_id ? 'selected' : '' }}>
                                {{ $competition->competition_name }}
                                ({{ $competition->year }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mentoring_form_group">
                    <label for="quota">
                        Jumlah Anggota Tambahan <span>*</span>
                    </label>

                    <input type="number"
                           name="quota"
                           id="quota"
                           min="1"
                           value="{{ old('quota', 1) }}"
                           required>

                    <small style="display: block; color: #999; font-size: 12px; margin-top: 6px;">
                        Jumlah anggota tambahan yang ingin direkrut,
                        tidak termasuk kamu sebagai pembuat postingan
                        sekaligus ketua tim.
                    </small>
                </div>

                <div class="mentoring_form_group">
                    <label for="deadline">
                        Batas Pendaftaran <span>*</span>
                    </label>

                    <input type="date"
                           name="deadline"
                           id="deadline"
                           min="{{ date('Y-m-d') }}"
                           value="{{ old('deadline') }}"
                           required>
                </div>

                <div class="mentoring_form_group full_width">
                    <label for="description">
                        Deskripsi Rekrutmen
                    </label>

                    <textarea name="description"
                              id="description"
                              rows="4"
                              placeholder="Jelaskan gambaran kompetisi, tujuan tim, dan informasi lainnya...">{{ old('description') }}</textarea>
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
                    <p>
                        Tambahkan posisi dan keterampilan yang dibutuhkan
                        untuk setiap anggota tim.
                    </p>
                </div>
            </div>

            <div id="requirementsContainer">

                <div class="requirement_card">
                    <div class="requirement_card_header">
                        <h4>Posisi 1</h4>
                    </div>

                    <div class="mentoring_form_grid">

                        <div class="mentoring_form_group">
                            <label>Nama Posisi <span>*</span></label>

                            <input type="text"
                                   name="requirements[0][required_role]"
                                   placeholder="Contoh: Programmer"
                                   required>
                        </div>

                        <div class="mentoring_form_group">
                            <label>Keterampilan yang Dibutuhkan <span>*</span></label>

                            <input type="text"
                                   name="requirements[0][required_skill]"
                                   placeholder="Contoh: Python, Laravel"
                                   required>
                        </div>

                        <div class="mentoring_form_group full_width">
                            <label>Persyaratan Portofolio <span>*</span></label>

                            <select name="requirements[0][portfolio_requirement]" required>
                                <option value="0">Tidak wajib</option>
                                <option value="1">Wajib</option>
                            </select>
                        </div>

                    </div>
                </div>

            </div>

            <button type="button"
                    class="mentoring_submit_button"
                    id="addRequirement"
                    style="margin-top: 15px;">
                <i class="bx bx-plus"></i>
                Tambah Posisi
            </button>

            <p id="requirementInfo" style="margin-top: 10px;">
                Jumlah posisi: 1
            </p>

            <div class="mentoring_form_footer">
                <button type="submit" class="mentoring_submit_button">
                    <i class="bx bx-send"></i>
                    Publikasikan Rekrutmen
                </button>
            </div>

        </div>
    </form>

</div>

<style>
    .requirement_card {
        border: 1px solid #e5e7eb;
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
        opacity: 0.5;
        cursor: not-allowed;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const container = document.getElementById('requirementsContainer');
    const addButton = document.getElementById('addRequirement');
    const quotaInput = document.getElementById('quota');
    const info = document.getElementById('requirementInfo');

    let requirementCount = 1;

    // Memperbarui informasi jumlah posisi.
    function updateRequirementInfo() {
        const total = container.querySelectorAll('.requirement_card').length;
        const quota = Number(quotaInput.value) || 0;

        info.textContent = `Jumlah posisi: ${total} dari ${quota} posisi yang dibutuhkan`;

        addButton.disabled = total >= quota || quota < 1;
    }

    // Menambahkan posisi baru.
    addButton.addEventListener('click', function () {

        const total = container.querySelectorAll('.requirement_card').length;
        const quota = Number(quotaInput.value);

        if (total >= quota || quota < 1) {
            return;
        }

        const index = requirementCount++;

        const card = document.createElement('div');
        card.className = 'requirement_card';

        card.innerHTML = `
            <div class="requirement_card_header">
                <h4>Posisi ${total + 1}</h4>

                <button type="button" class="remove_requirement">
                    Hapus
                </button>
            </div>

            <div class="mentoring_form_grid">

                <div class="mentoring_form_group">
                    <label>Nama Posisi <span>*</span></label>

                    <input type="text"
                           name="requirements[${index}][required_role]"
                           placeholder="Contoh: UI/UX Designer"
                           required>
                </div>

                <div class="mentoring_form_group">
                    <label>Keterampilan yang Dibutuhkan <span>*</span></label>

                    <input type="text"
                           name="requirements[${index}][required_skill]"
                           placeholder="Contoh: Figma, UI Design"
                           required>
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

    // Menghapus posisi secara manual.
    container.addEventListener('click', function (event) {

        if (event.target.classList.contains('remove_requirement')) {

            const cards = container.querySelectorAll('.requirement_card');

            // Minimal harus ada satu posisi.
            if (cards.length <= 1) {
                return;
            }

            event.target.closest('.requirement_card').remove();

            updatePositionNumbers();
            updateRequirementInfo();
        }
    });

    // Mengatur ulang nomor posisi.
    function updatePositionNumbers() {

        const cards = container.querySelectorAll('.requirement_card');

        cards.forEach((card, index) => {
            card.querySelector('h4').textContent = `Posisi ${index + 1}`;
        });
    }

    // Menyesuaikan jumlah posisi ketika kuota dikurangi.
    quotaInput.addEventListener('input', function () {

        const quota = Number(quotaInput.value);

        // Jangan menghapus posisi ketika input sedang kosong.
        if (!quotaInput.value || quota < 1) {
            updateRequirementInfo();
            return;
        }

        let cards = container.querySelectorAll('.requirement_card');

        // Hapus posisi berlebih dari urutan paling bawah.
        while (cards.length > quota) {

            cards[cards.length - 1].remove();

            cards = container.querySelectorAll('.requirement_card');
        }

        updatePositionNumbers();
        updateRequirementInfo();
    });

    updateRequirementInfo();

});
</script>
@endsection
