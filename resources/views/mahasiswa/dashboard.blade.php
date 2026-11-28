@extends('mahasiswa.layouts.main')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
<div class="page_content">

    {{-- Welcome Section --}}
    <div class="welcome_section">
        <div>
            <h2>Selamat Datang, {{ auth()->user()->name }}!</h2>
            <p>
                Pantau perkembangan kompetisi dan aktivitas mentoringmu
                melalui Klinik Prestasi.
            </p>
        </div>
        <div class="welcome_icon">
            <i class='bx bx-trophy'></i>
        </div>
    </div>

    {{-- Statistics Cards --}}
    <div class="dashboard_stats">

        <div class="stat_card">
            <div class="stat_icon blue">
                <i class='bx bx-trophy'></i>
            </div>
            <div>
                <p>Kompetisi Diikuti</p>
                <h3>{{ $kompetisiDiikuti }}</h3>
            </div>
        </div>

        <div class="stat_card">
            <div class="stat_icon purple">
                <i class='bx bx-group'></i>
            </div>
            <div>
                <p>Tim Aktif</p>
                <h3>{{ $timAktif }}</h3>
            </div>
        </div>

        <div class="stat_card">
            <div class="stat_icon orange">
                <i class='bx bx-time-five'></i>
            </div>
            <div>
                <p>Pengajuan Pending</p>
                <h3>{{ $pengajuanPending }}</h3>
            </div>
        </div>

        <div class="stat_card">
            <div class="stat_icon green">
                <i class='bx bx-message-rounded-dots'></i>
            </div>
            <div>
                <p>Permintaan Mentoring Aktif</p>
                <h3>{{ $permintaanMentoringAktif }}</h3>
            </div>
        </div>

    </div>

    {{-- Recommended Competitions --}}
    <div class="dashboard_section">
        <div class="section_header">
            <div>
                <h3>Rekomendasi Kompetisi</h3>
                <p>Lowongan kompetisi yang masih tersedia.</p>
            </div>
        </div>

        <div class="competition_list">
            @forelse ($rekomendasiKompetisi as $post)
                <div class="competition_item">
                    <div class="competition_info">
                        <h4>
                            {{ $post->competition?->competition_name ?? 'Kompetisi' }}
                        </h4>

                        <p class="competition_description">
                            {{ $post->description ?: 'Belum ada deskripsi kompetisi.' }}
                        </p>

                        <div class="competition_meta">
                            <span>
                                <i class='bx bx-calendar'></i>
                                Deadline:
                                {{ \Carbon\Carbon::parse($post->deadline)->format('d M Y') }}
                            </span>

                            <span>
                                <i class='bx bx-user'></i>
                                Sisa kuota:
                                {{ max(0, $post->quota - $post->filled_quota) }}
                            </span>
                        </div>

                        <div class="competition_action">
                            <a href="{{ route('mahasiswa.competitions.show', $post->post_id) }}">
                                Lihat Detail
                                <i class='bx bx-right-arrow-alt'></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty_state">
                    <i class='bx bx-search-alt'></i>
                    <p>Belum ada rekomendasi kompetisi saat ini.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Recent Activities --}}
    <div class="dashboard_section">
        <div class="section_header">
            <div>
                <h3>Aktivitas Terbaru</h3>
                <p>Riwayat pengajuan dan permintaan mentoringmu.</p>
            </div>
        </div>

        <div class="activity_list">
            @forelse ($aktivitasTerbaru as $aktivitas)
                <div class="activity_item">
                    <div class="activity_icon">
                        <i class='bx bx-history'></i>
                    </div>

                    <div class="activity_info">
                        <h4>{{ $aktivitas['jenis'] }}</h4>
                        <p>{{ $aktivitas['nama'] }}</p>
                        <span>
                            {{ $aktivitas['tanggal']?->format('d M Y, H:i') }}
                        </span>
                    </div>

                    <div class="activity_status">
                        {{ $aktivitas['status'] }}
                    </div>
                </div>
            @empty
                <div class="empty_state">
                    <i class='bx bx-calendar-check'></i>
                    <p>Belum ada aktivitas terbaru.</p>
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection
