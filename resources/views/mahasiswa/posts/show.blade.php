
@extends('mahasiswa.layouts.main')

@section('title', 'Detail Rekrutmen')
@section('breadcrumb', 'Detail Rekrutmen')

@section('content')
<div class="page_content">

    <div class="mentoring_heading">
        <div>
            <h2>Detail Rekrutmen</h2>
            <p>Tinjau dan kelola mahasiswa yang mengajukan diri ke tim kamu.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mentoring_alert success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mentoring_alert error">
            {{ session('error') }}
        </div>
    @endif

    <a href="{{ route('mahasiswa.posts.index') }}"
   style="display: inline-flex; align-items: center; gap: 6px; color: #4070F4; text-decoration: none; margin-bottom: 20px;">
    <i class="bx bx-arrow-back"></i>
    Kembali ke Rekrutmen Saya
</a>

    {{-- INFORMASI POSTINGAN --}}
    <div class="mentoring_form_card" style="margin-bottom: 20px;">

        <h3>{{ $post->competition->competition_name ?? 'Kompetisi tidak tersedia' }}</h3>

        <p style="color: #777; margin-top: 8px;">
            <i class="bx bx-calendar"></i>
            Deadline:
            {{ \Carbon\Carbon::parse($post->deadline)->format('d M Y') }}
        </p>

        <p style="margin-top: 15px;">
            {{ $post->description ?? 'Tidak ada deskripsi rekrutmen.' }}
        </p>

        <div class="mentoring_form_grid" style="margin-top: 20px;">

            <div class="mentoring_form_group">
                <p style="color: #777; font-size: 13px;">Kuota Tambahan</p>
                <h3>{{ $post->quota }} orang</h3>
            </div>

            <div class="mentoring_form_group">
                <p style="color: #777; font-size: 13px;">Sudah Diterima</p>
                <h3>{{ $post->filled_quota }} orang</h3>
            </div>

            <div class="mentoring_form_group">
                <p style="color: #777; font-size: 13px;">Menunggu Review</p>
                <h3>{{ $post->responses->where('status', 'Pending')->count() }} orang</h3>
            </div>

        </div>
    </div>

    {{-- POSISI YANG DIBUKA --}}
    <div class="mentoring_form_card" style="margin-bottom: 20px;">

        <h3 class="mentoring_section_heading">
            <i class="bx bx-briefcase"></i>
            Posisi yang Dibuka
        </h3>

        <div class="mentoring_form_grid">

            @foreach($post->roleRequirements as $role)
                <div class="mentoring_form_group"
                     style="padding: 15px; background: #f8f9fc; border-radius: 10px;">

                    <strong>{{ $role->required_role }}</strong>

                    <p style="color: #777; margin-top: 6px;">
                        Keahlian: {{ $role->required_skill }}
                    </p>

                    <p style="font-size: 13px; margin-top: 5px;">
                        Status:
                        <strong>{{ $role->slot_status }}</strong>
                    </p>

                </div>
            @endforeach

        </div>
    </div>

    {{-- DAFTAR PELAMAR PENDING --}}
    <div class="mentoring_form_card" style="margin-bottom: 20px;">

        <h3 class="mentoring_section_heading">
            <i class="bx bx-time-five"></i>
            Menunggu Tinjauan
            <span style="color: #d69e00; font-size: 14px;">
                ({{ $post->responses->where('status', 'Pending')->count() }})
            </span>
        </h3>

        @php
            $pendingResponses = $post->responses->where('status', 'Pending');
        @endphp

        @forelse($pendingResponses as $response)

            @php
                $profile = $response->profile;
                $modalId = 'profileModal' . $response->response_id;
            @endphp

            <div style="padding: 18px 0; border-bottom: 1px solid #eee;">

                {{-- BAGIAN CARD YANG BISA DIKLIK --}}
                <div role="button"
                     tabindex="0"
                     data-bs-toggle="modal"
                     data-bs-target="#{{ $modalId }}"
                     onclick="event.stopPropagation();"
                     onkeydown="if(event.key === 'Enter' || event.key === ' ') { event.preventDefault(); bootstrap.Modal.getOrCreateInstance(document.getElementById('{{ $modalId }}')).show(); }"
                     style="display: flex; justify-content: space-between; gap: 15px; flex-wrap: wrap; cursor: pointer; padding: 12px; border-radius: 10px; transition: background 0.2s;"
                     onmouseover="this.style.background='#f8f9fc'"
                     onmouseout="this.style.background='transparent'">

                    <div>
                        <h4 style="margin-bottom: 7px;">
                            {{ $profile?->user?->name ?? 'Nama tidak tersedia' }}
                            <i class="bx bx-link-external"
                               style="font-size: 14px; color: #4070F4;"></i>
                        </h4>

                        <p style="color: #777; font-size: 13px;">
                            NIM: {{ $profile?->nim ?? '-' }}
                        </p>

                        <p style="color: #777; font-size: 13px;">
                            Posisi: {{ $response->roleRequirement?->required_role ?? '-' }}
                        </p>

                        <p style="color: #777; font-size: 13px;">
                            Keahlian: {{ $response->roleRequirement?->required_skill ?? '-' }}
                        </p>

                        <p style="color: #777; font-size: 13px;">
                            Tanggal pengajuan:
                            {{ \Carbon\Carbon::parse($response->response_date)->format('d M Y') }}
                        </p>

                        <small style="color: #4070F4;">
                            <i class="bx bx-user"></i>
                            Klik untuk melihat profil
                        </small>
                    </div>

                    <span style="background: #fff8e1; color: #9a7200; padding: 7px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; height: fit-content;">
                        Pending
                    </span>

                </div>

                {{-- TOMBOL TERIMA DAN TOLAK --}}
                <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 15px; flex-wrap: wrap;">

                    <form action="{{ route('mahasiswa.posts.responses.reject', [$post->post_id, $response->response_id]) }}"
                          method="POST"
                          class="confirmation-form"
                          data-action="reject">
                        @csrf

                        <button type="submit"
                            style="background: #fff; color: #dc3545; border: 1px solid #dc3545; padding: 9px 16px; border-radius: 7px; cursor: pointer;">
                            <i class="bx bx-x"></i>
                            Tolak
                        </button>
                    </form>

                    <form action="{{ route('mahasiswa.posts.responses.accept', [$post->post_id, $response->response_id]) }}"
                          method="POST"
                          class="confirmation-form"
                          data-action="accept">
                        @csrf

                        <button type="submit"
                            style="background: #4070F4; color: white; border: none; padding: 9px 16px; border-radius: 7px; cursor: pointer;">
                            <i class="bx bx-check"></i>
                            Terima
                        </button>
                    </form>

                </div>

            </div>

            {{-- POPUP PROFIL PELAMAR PENDING --}}
            <div class="modal fade"
                 id="{{ $modalId }}"
                 tabindex="-1"
                 aria-labelledby="{{ $modalId }}Label"
                 aria-hidden="true">

                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title" id="{{ $modalId }}Label">
                                Profil Mahasiswa
                            </h5>

                            <button type="button"
                                    class="btn-close"
                                    data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                        </div>

                        <div class="modal-body">

                            {{-- PORTOFOLIO --}}
                            <div class="modal-profile-portfolio">
                                <h6>
                                    <i class="bx bx-link"></i>
                                    Portofolio
                                </h6>

                                @if($profile?->portfolio)
                                    <a href="{{ $profile->portfolio }}"
                                    target="_blank"
                                    rel="noopener noreferrer">
                                        <i class="bx bx-link-external"></i>
                                        Buka Portofolio
                                    </a>
                                @else
                                    <p style="color: #777; margin: 0;">
                                        Mahasiswa belum mencantumkan portofolio.
                                    </p>
                                @endif
                            </div>

                            <div class="modal-profile-item">
                                <h6>NAMA LENGKAP</h6>
                                <p>{{ $profile?->user?->name ?? '-' }}</p>
                            </div>

                            <div class="modal-profile-item">
                                <h6>NIM</h6>
                                <p>{{ $profile?->nim ?? '-' }}</p>
                            </div>

                            <div class="modal-profile-item">
                                <h6>KODE MAHASISWA</h6>
                                <p>{{ $profile?->code ?? '-' }}</p>
                            </div>

                            <div class="modal-profile-item">
                                <h6>ANGKATAN</h6>
                                <p>
                                    {{ $profile?->batch?->batch_name
                                        ?? $profile?->batch?->name
                                        ?? $profile?->batch_id
                                        ?? '-' }}
                                </p>
                            </div>

                            <div class="modal-profile-item">
                                <h6>FAKULTAS</h6>
                                <p>
                                    {{ $profile?->faculty?->faculty_name
                                        ?? $profile?->faculty?->name
                                        ?? $profile?->faculty_id
                                        ?? '-' }}
                                </p>
                            </div>

                            <div class="modal-profile-item">
                                <h6>PROGRAM STUDI</h6>
                                <p>
                                    {{ $profile?->major?->major_name
                                        ?? $profile?->major?->name
                                        ?? $profile?->major_id
                                        ?? '-' }}
                                </p>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="button"
                                    class="btn btn-secondary"
                                    data-bs-dismiss="modal">
                                Tutup
                            </button>
                        </div>

                    </div>
                </div>
            </div>

        @empty

            <div style="text-align: center; padding: 30px 15px;">
                <i class="bx bx-user-check" style="font-size: 45px; color: #aaa;"></i>

                <h4 style="margin-top: 10px;">Tidak Ada Pengajuan Pending</h4>

                <p style="color: #777; margin-top: 6px;">
                    Semua pengajuan sudah ditinjau atau belum ada mahasiswa yang mendaftar.
                </p>
            </div>

        @endforelse

    </div>

    {{-- HASIL TINJAUAN: ACCEPTED DAN REJECTED --}}
    <div class="mentoring_form_card">

        <h3 class="mentoring_section_heading">
            <i class="bx bx-clipboard"></i>
            Hasil Tinjauan
            <span style="color: #777; font-size: 14px;">
                ({{ $post->responses->whereIn('status', ['Accepted', 'Rejected'])->count() }})
            </span>
        </h3>

        @php
            $processedResponses = $post->responses->whereIn('status', ['Accepted', 'Rejected']);
        @endphp

        @forelse($processedResponses as $response)

            @php
                $profile = $response->profile;
                $modalId = 'profileModal' . $response->response_id;
            @endphp

            <div style="padding: 18px 0; border-bottom: 1px solid #eee;">

                {{-- BAGIAN CARD YANG BISA DIKLIK --}}
                <div role="button"
                     tabindex="0"
                     data-bs-toggle="modal"
                     data-bs-target="#{{ $modalId }}"
                     onclick="event.stopPropagation();"
                     onkeydown="if(event.key === 'Enter' || event.key === ' ') { event.preventDefault(); bootstrap.Modal.getOrCreateInstance(document.getElementById('{{ $modalId }}')).show(); }"
                     style="display: flex; justify-content: space-between; gap: 15px; flex-wrap: wrap; cursor: pointer; padding: 12px; border-radius: 10px; transition: background 0.2s;"
                     onmouseover="this.style.background='#f8f9fc'"
                     onmouseout="this.style.background='transparent'">

                    <div>
                        <h4 style="margin-bottom: 7px;">
                            {{ $profile?->user?->name ?? 'Nama tidak tersedia' }}
                            <i class="bx bx-link-external"
                               style="font-size: 14px; color: #4070F4;"></i>
                        </h4>

                        <p style="color: #777; font-size: 13px;">
                            NIM: {{ $profile?->nim ?? '-' }}
                        </p>

                        <p style="color: #777; font-size: 13px;">
                            Posisi: {{ $response->roleRequirement?->required_role ?? '-' }}
                        </p>

                        <p style="color: #777; font-size: 13px;">
                            Keahlian: {{ $response->roleRequirement?->required_skill ?? '-' }}
                        </p>

                        <p style="color: #777; font-size: 13px;">
                            Tanggal pengajuan:
                            {{ \Carbon\Carbon::parse($response->response_date)->format('d M Y') }}
                        </p>

                        <small style="color: #4070F4;">
                            <i class="bx bx-user"></i>
                            Klik untuk melihat profil
                        </small>
                    </div>

                    @if($response->status === 'Accepted')
                        <span style="background: #e8f5e9; color: #2e7d32; padding: 7px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; height: fit-content;">
                            Accepted
                        </span>
                    @else
                        <span style="background: #ffebee; color: #c62828; padding: 7px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; height: fit-content;">
                            Rejected
                        </span>
                    @endif

                </div>

            </div>

            {{-- POPUP PROFIL PELAMAR ACCEPTED / REJECTED --}}
            <div class="modal fade"
                 id="{{ $modalId }}"
                 tabindex="-1"
                 aria-labelledby="{{ $modalId }}Label"
                 aria-hidden="true">

                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title" id="{{ $modalId }}Label">
                                Profil Mahasiswa
                            </h5>

                            <button type="button"
                                    class="btn-close"
                                    data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                        </div>

                        <div class="modal-body">

                            {{-- PORTOFOLIO PALING ATAS --}}
                            <div style="background: #f0f4ff; padding: 18px; border-radius: 10px; margin-bottom: 20px;">
                                <h6 style="font-weight: 700; margin-bottom: 12px;">
                                    <i class="bx bx-link"></i>
                                    Portofolio
                                </h6>

                                @if($profile?->portfolio)
                                    <a href="{{ $profile->portfolio }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="btn btn-primary"
                                       onclick="event.stopPropagation();">
                                        <i class="bx bx-link-external"></i>
                                        Buka Portofolio
                                    </a>
                                @else
                                    <p style="color: #777; margin: 0;">
                                        Mahasiswa belum mencantumkan portofolio.
                                    </p>
                                @endif
                            </div>

                            <div style="margin-bottom: 15px;">
                                <h6 style="font-weight: 700;">Nama Lengkap</h6>
                                <p>{{ $profile?->user?->name ?? '-' }}</p>
                            </div>

                            <div style="margin-bottom: 15px;">
                                <h6 style="font-weight: 700;">NIM</h6>
                                <p>{{ $profile?->nim ?? '-' }}</p>
                            </div>

                            <div style="margin-bottom: 15px;">
                                <h6 style="font-weight: 700;">Kode Mahasiswa</h6>
                                <p>{{ $profile?->code ?? '-' }}</p>
                            </div>

                            <div style="margin-bottom: 15px;">
                                <h6 style="font-weight: 700;">Angkatan</h6>
                                <p>
                                    {{ $profile?->batch?->batch_name
                                        ?? $profile?->batch?->name
                                        ?? $profile?->batch_id
                                        ?? '-' }}
                                </p>
                            </div>

                            <div style="margin-bottom: 15px;">
                                <h6 style="font-weight: 700;">Fakultas</h6>
                                <p>
                                    {{ $profile?->faculty?->faculty_name
                                        ?? $profile?->faculty?->name
                                        ?? $profile?->faculty_id
                                        ?? '-' }}
                                </p>
                            </div>

                            <div style="margin-bottom: 15px;">
                                <h6 style="font-weight: 700;">Program Studi</h6>
                                <p>
                                    {{ $profile?->major?->major_name
                                        ?? $profile?->major?->name
                                        ?? $profile?->major_id
                                        ?? '-' }}
                                </p>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button type="button"
                                    class="btn btn-secondary"
                                    data-bs-dismiss="modal">
                                Tutup
                            </button>
                        </div>

                    </div>
                </div>
            </div>

        @empty

            <div style="text-align: center; padding: 30px 15px;">
                <i class="bx bx-clipboard" style="font-size: 45px; color: #aaa;"></i>

                <h4 style="margin-top: 10px;">Belum Ada Hasil Tinjauan</h4>

                <p style="color: #777; margin-top: 6px;">
                    Pelamar yang sudah diterima atau ditolak akan muncul di sini.
                </p>
            </div>

        @endforelse

    </div>

</div>
@endsection

{{-- SWEETALERT KONFIRMASI --}}
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.querySelectorAll('.confirmation-form').forEach(function(form) {

    form.addEventListener('submit', function(event) {
        event.preventDefault();

        const action = form.dataset.action;
        const isAccept = action === 'accept';

        Swal.fire({
            title: isAccept ? 'Terima pelamar ini?' : 'Tolak pengajuan ini?',
            text: isAccept
                ? 'Mahasiswa akan dimasukkan sebagai anggota aktif tim kamu.'
                : 'Pengajuan mahasiswa ini akan diubah menjadi Rejected.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: isAccept ? '#4070F4' : '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: isAccept ? 'Ya, Terima' : 'Ya, Tolak',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });

});
</script>
@endpush
