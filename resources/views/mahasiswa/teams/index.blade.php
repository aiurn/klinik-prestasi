@extends('mahasiswa.layouts.main')

@section('title', 'Tim Saya')
@section('breadcrumb', 'Tim Saya')

@section('content')
<div class="page_content">

    <div class="team_heading">
        <div>
            <h2>Tim Saya</h2>
            <p>Lihat tim kompetisi dan anggota yang sedang bekerja sama denganmu.</p>
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="team_summary">
        <div class="team_summary_card">
            <div class="team_summary_icon">
                <i class='bx bx-group'></i>
            </div>
            <div>
                <h3>{{ $totalTimAktif }}</h3>
                <p>Tim Aktif</p>
            </div>
        </div>
    </div>

    {{-- Daftar Tim --}}
    <div class="team_list_heading">
        <h3>Daftar Tim</h3>
        <span>{{ $timSaya->total() }} tim</span>
    </div>

    <div class="team_grid">

        @forelse ($timSaya as $team)

            @php
                $anggotaAktif = $team->teamMembers;
                $anggotaSaya = $anggotaAktif->firstWhere(
                    'profile_id',
                    $profile?->profile_id
                );
            @endphp

            <div class="team_card">

                <div class="team_card_header">
                    <span class="team_competition_label">
                        <i class='bx bx-trophy'></i>
                        {{ $team->competition?->cluster ?? 'Kompetisi' }}
                    </span>

                    <span class="team_status">
                        <span></span>
                        Aktif
                    </span>
                </div>

                <div class="team_card_body">

                    <h3>
                        {{ $team->competition?->competition_name ?? 'Kompetisi tidak tersedia' }}
                    </h3>

                    <p class="team_description">
                        {{ \Illuminate\Support\Str::limit(
                            $team->post?->description ?? 'Belum ada deskripsi tim.',
                            110
                        ) }}
                    </p>

                    <div class="team_information">
                        <div>
                            <i class='bx bx-user'></i>
                            <span>Peran kamu:</span>
                            <strong>{{ $anggotaSaya?->team_role ?? '-' }}</strong>
                        </div>

                        <div>
                            <i class='bx bx-group'></i>
                            <span>Anggota aktif:</span>
                            <strong>{{ $anggotaAktif->count() }} orang</strong>
                        </div>
                    </div>

                    <div class="team_members">
                        <p>Anggota Tim</p>

                        <div class="team_avatar_list">
                            @foreach ($anggotaAktif->take(5) as $anggota)
                                <div class="team_avatar"
                                     title="{{ $anggota->profile?->user?->name ?? 'Mahasiswa' }}">
                                    {{ strtoupper(substr(
                                        $anggota->profile?->user?->name ?? 'M',
                                        0,
                                        1
                                    )) }}
                                </div>
                            @endforeach

                            @if ($anggotaAktif->count() > 5)
                                <div class="team_avatar team_avatar_more">
                                    +{{ $anggotaAktif->count() - 5 }}
                                </div>
                            @endif
                        </div>
                    </div>

                </div>

            </div>

        @empty

            <div class="team_empty">
                <i class='bx bx-group'></i>
                <h3>Belum Bergabung dengan Tim</h3>
                <p>
                    Kamu belum memiliki tim kompetisi yang aktif.
                    Yuk, temukan kompetisi dan ajukan dirimu!
                </p>

                <a href="{{ route('mahasiswa.competitions.index') }}">
                    Jelajahi Kompetisi
                    <i class='bx bx-right-arrow-alt'></i>
                </a>
            </div>

        @endforelse

    </div>

    @if ($timSaya->hasPages())
        <div class="team_pagination">
            {{ $timSaya->links() }}
        </div>
    @endif

</div>
@endsection
