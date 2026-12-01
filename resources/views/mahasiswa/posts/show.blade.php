@extends('mahasiswa.layouts.main')

@section('title', 'Detail Rekrutmen')
@section('breadcrumb', 'Detail Rekrutmen')

@section('content')
<style>
.profile-modal{display:none;position:fixed;inset:0;z-index:99999;align-items:center;justify-content:center;padding:20px;background:rgba(20,27,45,.58);overflow-y:auto}
.profile-modal[hidden]{display:none!important}
.profile-modal.is-open{display:flex!important}
.profile-modal-dialog{width:100%;max-width:540px;max-height:calc(100vh - 40px);overflow-y:auto;background:#fff;border-radius:16px;box-shadow:0 20px 60px rgba(0,0,0,.22);animation:profileModalIn .18s ease-out}
@keyframes profileModalIn{from{opacity:0;transform:translateY(12px) scale(.98)}to{opacity:1;transform:translateY(0) scale(1)}}
.profile-modal-header{display:flex;align-items:center;justify-content:space-between;padding:20px 24px;border-bottom:1px solid #edf0f5}
.profile-modal-header h3{margin:0;color:#202633;font-size:18px;font-weight:700}
.profile-modal-close{display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;border:0;border-radius:8px;background:#f1f3f7;color:#596273;font-size:20px;cursor:pointer}
.profile-modal-body{padding:24px}
.profile-portfolio{padding:19px;margin-bottom:24px;border:1px solid #dce6ff;border-radius:12px;background:#f2f6ff}
.profile-portfolio h4{margin:0 0 13px;color:#30394b;font-size:14px;font-weight:700}
.profile-portfolio a{display:inline-flex;align-items:center;gap:8px;padding:10px 15px;border-radius:8px;background:#4070F4;color:#fff;font-size:14px;font-weight:600;text-decoration:none}
.profile-portfolio a:hover{background:#315fd8;color:#fff}
.profile-portfolio p{margin:0;color:#777;font-size:13px}
.profile-detail-item{margin-bottom:18px}
.profile-detail-item:last-child{margin-bottom:0}
.profile-detail-item h4{margin:0 0 5px;color:#8991a0;font-size:11px;font-weight:700;letter-spacing:.5px;text-transform:uppercase}
.profile-detail-item p{margin:0;color:#252b36;font-size:15px;font-weight:500;overflow-wrap:anywhere}
.profile-modal-footer{display:flex;justify-content:flex-end;padding:15px 24px;border-top:1px solid #edf0f5}
.profile-modal-footer button{padding:9px 18px;border:0;border-radius:8px;background:#eef1f5;color:#4c5565;font-weight:600;cursor:pointer}
.applicant-clickable{display:flex;justify-content:space-between;gap:15px;flex-wrap:wrap;padding:14px;border-radius:10px;cursor:pointer;transition:background .18s ease}
.applicant-clickable:hover,.applicant-clickable:focus{background:#f5f7fc;outline:none}
body.profile-modal-open{overflow:hidden}
@media(max-width:600px){.profile-modal{padding:12px}.profile-modal-dialog{max-height:calc(100vh - 24px)}.profile-modal-header,.profile-modal-body{padding:18px}}
</style>

<div class="page_content">
    <div class="mentoring_heading">
        <div>
            <h2>Detail Rekrutmen</h2>
            <p>Tinjau dan kelola mahasiswa yang mengajukan diri ke tim kamu.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mentoring_alert success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mentoring_alert error">{{ session('error') }}</div>
    @endif

    <a href="{{ route('mahasiswa.posts.index') }}"
       style="display:inline-flex;align-items:center;gap:6px;color:#4070F4;text-decoration:none;margin-bottom:20px;">
        <i class="bx bx-arrow-back"></i>
        Kembali ke Rekrutmen Saya
    </a>

    {{-- AKSI POSTINGAN --}}
    <div style="display:flex;justify-content:flex-end;gap:10px;flex-wrap:wrap;margin-bottom:20px;">
        <a href="{{ route('mahasiswa.posts.edit', $post->post_id) }}"
           style="display:inline-flex;align-items:center;gap:7px;padding:10px 16px;border-radius:8px;background:#4070F4;color:#fff;text-decoration:none;font-weight:600;">
            <i class="bx bx-edit"></i>
            Edit Rekrutmen
        </a>

        <form action="{{ route('mahasiswa.posts.destroy', $post->post_id) }}"
              method="POST"
              class="confirmation-form"
              data-action="delete">
            @csrf
            @method('DELETE')
            <button type="submit"
                    style="display:inline-flex;align-items:center;gap:7px;padding:10px 16px;border-radius:8px;background:#fff;color:#dc3545;border:1px solid #dc3545;border-radius:8px;font-weight:600;cursor:pointer;">
                <i class="bx bx-trash"></i>
                Hapus Rekrutmen
            </button>
        </form>
    </div>

    {{-- INFORMASI POSTINGAN --}}
    <div class="mentoring_form_card" style="margin-bottom:20px;">
        <h3>{{ $post->competition->competition_name ?? 'Kompetisi tidak tersedia' }}</h3>
        <p style="color:#777;margin-top:8px;">
            <i class="bx bx-calendar"></i>
            Deadline: {{ \Carbon\Carbon::parse($post->deadline)->format('d M Y') }}
        </p>
        <p style="margin-top:15px;">{{ $post->description ?? 'Tidak ada deskripsi rekrutmen.' }}</p>

        <div class="mentoring_form_grid" style="margin-top:20px;">
            <div class="mentoring_form_group">
                <p style="color:#777;font-size:13px;">Kuota Tambahan</p>
                <h3>{{ $post->quota }} orang</h3>
            </div>
            <div class="mentoring_form_group">
                <p style="color:#777;font-size:13px;">Sudah Diterima</p>
                <h3>{{ $post->filled_quota }} orang</h3>
            </div>
            <div class="mentoring_form_group">
                <p style="color:#777;font-size:13px;">Menunggu Review</p>
                <h3>{{ $post->responses->where('status', 'Pending')->count() }} orang</h3>
            </div>
        </div>
    </div>

    {{-- POSISI YANG DIBUKA --}}
    <div class="mentoring_form_card" style="margin-bottom:20px;">
        <h3 class="mentoring_section_heading">
            <i class="bx bx-briefcase"></i>
            Posisi yang Dibuka
        </h3>
        <div class="mentoring_form_grid">
            @foreach($post->roleRequirements as $role)
                <div class="mentoring_form_group" style="padding:15px;background:#f8f9fc;border-radius:10px;">
                    <strong>{{ $role->required_role }}</strong>
                    <p style="color:#777;margin-top:6px;">Keahlian: {{ $role->required_skill }}</p>
                    <p style="font-size:13px;margin-top:5px;">Status: <strong>{{ $role->slot_status }}</strong></p>
                </div>
            @endforeach
        </div>
    </div>

    {{-- PENDING --}}
    <div class="mentoring_form_card" style="margin-bottom:20px;">
        <h3 class="mentoring_section_heading">
            <i class="bx bx-time-five"></i>
            Menunggu Tinjauan
            <span style="color:#d69e00;font-size:14px;">({{ $post->responses->where('status', 'Pending')->count() }})</span>
        </h3>

        @php $pendingResponses = $post->responses->where('status', 'Pending'); @endphp

        @forelse($pendingResponses as $response)
            @php
                $profile = $response->profile;
                $modalId = 'profileModal' . $response->response_id;
            @endphp

            <div style="padding:18px 0;border-bottom:1px solid #eee;">
                <div class="applicant-clickable" role="button" tabindex="0"
                     data-profile-modal="{{ $modalId }}"
                     aria-label="Lihat profil {{ $profile?->user?->name ?? 'mahasiswa' }}">
                    <div>
                        <h4 style="margin-bottom:7px;">
                            {{ $profile?->user?->name ?? 'Nama tidak tersedia' }}
                            <i class="bx bx-link-external" style="font-size:14px;color:#4070F4;"></i>
                        </h4>
                        <p style="color:#777;font-size:13px;">NIM: {{ $profile?->nim ?? '-' }}</p>
                        <p style="color:#777;font-size:13px;">Posisi: {{ $response->roleRequirement?->required_role ?? '-' }}</p>
                        <p style="color:#777;font-size:13px;">Keahlian: {{ $response->roleRequirement?->required_skill ?? '-' }}</p>
                        <p style="color:#777;font-size:13px;">
                            Tanggal pengajuan: {{ \Carbon\Carbon::parse($response->response_date)->format('d M Y') }}
                        </p>
                        <small style="color:#4070F4;"><i class="bx bx-user"></i> Klik untuk melihat profil</small>
                    </div>
                    <span style="background:#fff8e1;color:#9a7200;padding:7px 12px;border-radius:20px;font-size:12px;font-weight:600;height:fit-content;">Pending</span>
                </div>

                <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:15px;flex-wrap:wrap;">
                    <form action="{{ route('mahasiswa.posts.responses.reject', [$post->post_id, $response->response_id]) }}"
                          method="POST" class="confirmation-form" data-action="reject">
                        @csrf
                        <button type="submit" style="background:#fff;color:#dc3545;border:1px solid #dc3545;padding:9px 16px;border-radius:7px;cursor:pointer;">
                            <i class="bx bx-x"></i> Tolak
                        </button>
                    </form>
                    <form action="{{ route('mahasiswa.posts.responses.accept', [$post->post_id, $response->response_id]) }}"
                          method="POST" class="confirmation-form" data-action="accept">
                        @csrf
                        <button type="submit" style="background:#4070F4;color:#fff;border:0;padding:9px 16px;border-radius:7px;cursor:pointer;">
                            <i class="bx bx-check"></i> Terima
                        </button>
                    </form>
                </div>
            </div>

            {{-- POPUP PENDING: TIDAK DITAMPILKAN SEBELUM CARD DIKLIK --}}
            <div hidden class="profile-modal" id="{{ $modalId }}" aria-hidden="true" role="dialog"
                 aria-modal="true" aria-labelledby="{{ $modalId }}Title">
                <div class="profile-modal-dialog">
                    <div class="profile-modal-header">
                        <h3 id="{{ $modalId }}Title">Profil Mahasiswa</h3>
                        <button type="button" class="profile-modal-close" data-close-profile-modal aria-label="Tutup">
                            <i class="bx bx-x"></i>
                        </button>
                    </div>
                    <div class="profile-modal-body">
                        <div class="profile-portfolio">
                            <h4><i class="bx bx-link"></i> Portofolio</h4>
                            @if($profile?->portfolio)
                                <a href="{{ $profile->portfolio }}" target="_blank" rel="noopener noreferrer">
                                    <i class="bx bx-link-external"></i> Buka Portofolio
                                </a>
                            @else
                                <p>Mahasiswa belum mencantumkan portofolio.</p>
                            @endif
                        </div>
                        <div class="profile-detail-item"><h4>Nama Lengkap</h4><p>{{ $profile?->user?->name ?? '-' }}</p></div>
                        <div class="profile-detail-item"><h4>NIM</h4><p>{{ $profile?->nim ?? '-' }}</p></div>
                        <div class="profile-detail-item"><h4>Kode Mahasiswa</h4><p>{{ $profile?->code ?? '-' }}</p></div>
                        <div class="profile-detail-item">
                            <h4>Angkatan</h4>
                            <p>{{ $profile?->batch?->batch_name ?? $profile?->batch?->name ?? $profile?->batch_id ?? '-' }}</p>
                        </div>
                        <div class="profile-detail-item">
                            <h4>Fakultas</h4>
                            <p>{{ $profile?->faculty?->faculty_name ?? $profile?->faculty?->name ?? $profile?->faculty_id ?? '-' }}</p>
                        </div>
                        <div class="profile-detail-item">
                            <h4>Program Studi</h4>
                            <p>{{ $profile?->major?->major_name ?? $profile?->major?->name ?? $profile?->major_id ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="profile-modal-footer">
                        <button type="button" data-close-profile-modal>Tutup</button>
                    </div>
                </div>
            </div>
        @empty
            <div style="text-align:center;padding:30px 15px;">
                <i class="bx bx-user-check" style="font-size:45px;color:#aaa;"></i>
                <h4 style="margin-top:10px;">Tidak Ada Pengajuan Pending</h4>
                <p style="color:#777;margin-top:6px;">Semua pengajuan sudah ditinjau atau belum ada mahasiswa yang mendaftar.</p>
            </div>
        @endforelse
    </div>

    {{-- HASIL TINJAUAN: ACCEPTED DAN REJECTED --}}
    <div class="mentoring_form_card">
        <h3 class="mentoring_section_heading">
            <i class="bx bx-clipboard"></i>
            Hasil Tinjauan
            <span style="color:#777;font-size:14px;">({{ $post->responses->whereIn('status', ['Accepted', 'Rejected'])->count() }})</span>
        </h3>

        @php $processedResponses = $post->responses->whereIn('status', ['Accepted', 'Rejected']); @endphp

        @forelse($processedResponses as $response)
            @php
                $profile = $response->profile;
                $modalId = 'profileModal' . $response->response_id;
            @endphp

            <div style="padding:18px 0;border-bottom:1px solid #eee;">
                <div class="applicant-clickable" role="button" tabindex="0"
                     data-profile-modal="{{ $modalId }}"
                     aria-label="Lihat profil {{ $profile?->user?->name ?? 'mahasiswa' }}">
                    <div>
                        <h4 style="margin-bottom:7px;">
                            {{ $profile?->user?->name ?? 'Nama tidak tersedia' }}
                            <i class="bx bx-link-external" style="font-size:14px;color:#4070F4;"></i>
                        </h4>
                        <p style="color:#777;font-size:13px;">NIM: {{ $profile?->nim ?? '-' }}</p>
                        <p style="color:#777;font-size:13px;">Posisi: {{ $response->roleRequirement?->required_role ?? '-' }}</p>
                        <p style="color:#777;font-size:13px;">Keahlian: {{ $response->roleRequirement?->required_skill ?? '-' }}</p>
                        <p style="color:#777;font-size:13px;">
                            Tanggal pengajuan: {{ \Carbon\Carbon::parse($response->response_date)->format('d M Y') }}
                        </p>
                        <small style="color:#4070F4;"><i class="bx bx-user"></i> Klik untuk melihat profil</small>
                    </div>

                    @if($response->status === 'Accepted')
                        <span style="background:#e8f5e9;color:#2e7d32;padding:7px 12px;border-radius:20px;font-size:12px;font-weight:600;height:fit-content;">Accepted</span>
                    @else
                        <span style="background:#ffebee;color:#c62828;padding:7px 12px;border-radius:20px;font-size:12px;font-weight:600;height:fit-content;">Rejected</span>
                    @endif
                </div>
            </div>

            {{-- POPUP ACCEPTED / REJECTED --}}
            <div hidden class="profile-modal" id="{{ $modalId }}" aria-hidden="true" role="dialog"
                 aria-modal="true" aria-labelledby="{{ $modalId }}Title">
                <div class="profile-modal-dialog">
                    <div class="profile-modal-header">
                        <h3 id="{{ $modalId }}Title">Profil Mahasiswa</h3>
                        <button type="button" class="profile-modal-close" data-close-profile-modal aria-label="Tutup">
                            <i class="bx bx-x"></i>
                        </button>
                    </div>
                    <div class="profile-modal-body">
                        <div class="profile-portfolio">
                            <h4><i class="bx bx-link"></i> Portofolio</h4>
                            @if($profile?->portfolio)
                                <a href="{{ $profile->portfolio }}" target="_blank" rel="noopener noreferrer">
                                    <i class="bx bx-link-external"></i> Buka Portofolio
                                </a>
                            @else
                                <p>Mahasiswa belum mencantumkan portofolio.</p>
                            @endif
                        </div>
                        <div class="profile-detail-item"><h4>Nama Lengkap</h4><p>{{ $profile?->user?->name ?? '-' }}</p></div>
                        <div class="profile-detail-item"><h4>NIM</h4><p>{{ $profile?->nim ?? '-' }}</p></div>
                        <div class="profile-detail-item"><h4>Kode Mahasiswa</h4><p>{{ $profile?->code ?? '-' }}</p></div>
                        <div class="profile-detail-item">
                            <h4>Angkatan</h4>
                            <p>{{ $profile?->batch?->batch_name ?? $profile?->batch?->name ?? $profile?->batch_id ?? '-' }}</p>
                        </div>
                        <div class="profile-detail-item">
                            <h4>Fakultas</h4>
                            <p>{{ $profile?->faculty?->faculty_name ?? $profile?->faculty?->name ?? $profile?->faculty_id ?? '-' }}</p>
                        </div>
                        <div class="profile-detail-item">
                            <h4>Program Studi</h4>
                            <p>{{ $profile?->major?->major_name ?? $profile?->major?->name ?? $profile?->major_id ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="profile-modal-footer">
                        <button type="button" data-close-profile-modal>Tutup</button>
                    </div>
                </div>
            </div>
        @empty
            <div style="text-align:center;padding:30px 15px;">
                <i class="bx bx-clipboard" style="font-size:45px;color:#aaa;"></i>
                <h4 style="margin-top:10px;">Belum Ada Hasil Tinjauan</h4>
                <p style="color:#777;margin-top:6px;">Pelamar yang sudah diterima atau ditolak akan muncul di sini.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    function openProfileModal(modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) return;
        modal.hidden = false;
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('profile-modal-open');
        const closeButton = modal.querySelector('[data-close-profile-modal]');
        if (closeButton) closeButton.focus();
    }

    function closeProfileModal(modal) {
        if (!modal) return;
        modal.classList.remove('is-open');
        modal.hidden = true;
        modal.setAttribute('aria-hidden', 'true');
        if (!document.querySelector('.profile-modal.is-open')) {
            document.body.classList.remove('profile-modal-open');
        }
    }

    document.querySelectorAll('[data-profile-modal]').forEach(function (card) {
        card.addEventListener('click', function () {
            openProfileModal(card.dataset.profileModal);
        });

        card.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                openProfileModal(card.dataset.profileModal);
            }
        });
    });

    document.querySelectorAll('[data-close-profile-modal]').forEach(function (button) {
        button.addEventListener('click', function () {
            closeProfileModal(button.closest('.profile-modal'));
        });
    });

    document.querySelectorAll('.profile-modal').forEach(function (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) closeProfileModal(modal);
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeProfileModal(document.querySelector('.profile-modal.is-open'));
        }
    });

    document.querySelectorAll('.confirmation-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            const action = form.dataset.action;
            const isAccept = action === 'accept';
            const isDelete = action === 'delete';

            Swal.fire({
                title: isDelete
                    ? 'Hapus postingan rekrutmen?'
                    : (isAccept ? 'Terima pelamar ini?' : 'Tolak pengajuan ini?'),
                text: isDelete
                    ? 'Postingan rekrutmen akan dihapus. Tindakan ini tidak dapat dibatalkan.'
                    : (isAccept
                        ? 'Mahasiswa akan dimasukkan sebagai anggota aktif tim kamu.'
                        : 'Pengajuan mahasiswa ini akan diubah menjadi Rejected.'),
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: (isAccept && !isDelete) ? '#4070F4' : '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: isDelete
                    ? 'Ya, Hapus'
                    : (isAccept ? 'Ya, Terima' : 'Ya, Tolak'),
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then(function (result) {
                if (result.isConfirmed) form.submit();
            });
        });
    });
});
</script>
@endpush
