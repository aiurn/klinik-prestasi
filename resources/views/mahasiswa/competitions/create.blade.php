
@extends('mahasiswa.layouts.main')

@section('title', 'Buat Kompetisi')
@section('breadcrumb', 'Buat Kompetisi')

@section('content')
<div class="page_content">

    <div class="mentoring_heading">
        <div>
            <h2>Buat Kompetisi</h2>
            <p>Tambahkan informasi kompetisi agar dapat digunakan untuk membentuk tim dan mencari anggota.</p>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="mentoring_alert success">
            <i class='bx bx-check-circle'></i>
            {{ session('success') }}
        </div>
    @endif

    @if (session('failed'))
        <div class="mentoring_alert error">
            <i class='bx bx-error-circle'></i>
            {{ session('failed') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mentoring_alert error">
            <div>
                <strong>Periksa kembali formulir:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- Formulir Buat Kompetisi --}}
    <div class="mentoring_form_card">

        <div class="mentoring_section_heading">
            <div class="mentoring_section_icon">
                <i class='bx bx-trophy'></i>
            </div>
            <div>
                <h3>Informasi Kompetisi</h3>
                <p>Lengkapi informasi kompetisi yang ingin kamu tambahkan.</p>
            </div>
        </div>

        <form action="{{ route('mahasiswa.competitions.store') }}" method="POST">
            @csrf

            <div class="mentoring_form_grid">

                {{-- Nama Kompetisi --}}
                <div class="mentoring_form_group full_width">
                    <label for="competition_name">Nama Kompetisi  <span class="text-danger">*</span></label>

                    <input
                        type="text"
                        name="competition_name"
                        id="competition_name"
                        value="{{ old('competition_name') }}"
                        placeholder="Contoh: Gemastik, PIMNAS, PKM"
                        maxlength="255"
                        required
                    >
                </div>

                {{-- Tahun --}}
                <div class="mentoring_form_group">
                    <label for="year">Tahun Kompetisi  <span class="text-danger">*</span></label>

                    <input
                        type="number"
                        name="year"
                        id="year"
                        value="{{ old('year', date('Y')) }}"
                        min="2000"
                        max="2100"
                        placeholder="Contoh: 2026"
                        required
                    >
                </div>

                {{-- Penyelenggara --}}
                <div class="mentoring_form_group">
                    <label for="organizing_institution">Penyelenggara  <span class="text-danger">*</span></label>

                    <input
                        type="text"
                        name="organizing_institution"
                        id="organizing_institution"
                        value="{{ old('organizing_institution') }}"
                        placeholder="Nama institusi penyelenggara"
                        maxlength="255"
                        required
                    >
                </div>

                {{-- Cluster --}}
                <div class="mentoring_form_group full_width">
                    <label for="cluster">Bidang Kompetisi  <span class="text-danger">*</span></label>

                    <input
                        type="text"
                        name="cluster"
                        id="cluster"
                        value="{{ old('cluster') }}"
                        placeholder="Contoh: Teknologi, Sains, Bisnis, Sosial"
                        maxlength="255"
                        required
                    >
                </div>

                {{-- Guidebook --}}
                <div class="mentoring_form_group full_width">
                    <label for="guidebook_link">
                        Link Buku Panduan
                        <span class="text-muted">(Opsional)</span>
                    </label>

                    <input
                        type="url"
                        name="guidebook_link"
                        id="guidebook_link"
                        value="{{ old('guidebook_link') }}"
                        placeholder="https://contoh.com/guidebook"
                    >
                </div>

            </div>

            <div class="mentoring_form_footer">
                <button type="submit" class="mentoring_submit_button">
                    <i class='bx bx-plus-circle'></i>
                    Buat Kompetisi
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
