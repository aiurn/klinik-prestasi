@extends('mahasiswa.layouts.main')

@section('title', 'Detail Kompetisi')
@section('breadcrumb', 'Detail Kompetisi')

@section('content')
<div class="page_content">

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="alert_message success">
            <i class='bx bx-check-circle'></i>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert_message error">
            <i class='bx bx-error-circle'></i>
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert_message error">
            <i class='bx bx-error-circle'></i>
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Back Button --}}
    <a href="{{ route('mahasiswa.dashboard') }}" class="back_link">
        <i class='bx bx-arrow-back'></i>
        Kembali ke Dashboard
    </a>

    {{-- Competition Information --}}
    <div class="competition_detail_card">

        <div class="detail_header">
            <div>
                <span class="detail_label">INFORMASI KOMPETISI</span>

                <h2>
                    {{ $post->competition?->competition_name ?? 'Kompetisi' }}
                </h2>

                <p>
                    Dipublikasikan pada
                    {{ \Carbon\Carbon::parse($post->post_date)->format('d M Y') }}
                </p>
            </div>

            <div class="detail_trophy">
                <i class='bx bx-trophy'></i>
            </div>
        </div>

        <div class="detail_stats">
            <div>
                <span>Deadline</span>
                <strong>
                    {{ \Carbon\Carbon::parse($post->deadline)->format('d M Y') }}
                </strong>
            </div>

            <div>
                <span>Total Kuota</span>
                <strong>{{ $post->quota }} Orang</strong>
            </div>

            <div>
                <span>Kuota Terisi</span>
                <strong>{{ $post->filled_quota }} Orang</strong>
            </div>

            <div>
                <span>Sisa Kuota</span>
                <strong>
                    {{ max(0, $post->quota - $post->filled_quota) }} Orang
                </strong>
            </div>
        </div>

        <div class="detail_description">
            <h3>Deskripsi Lowongan</h3>
            <p>
                {{ $post->description ?: 'Belum ada deskripsi lowongan.' }}
            </p>
        </div>

    </div>

    {{-- Position Requirements --}}
    <div class="dashboard_section position_section">

        <div class="section_header">
            <h3>Posisi yang Dibutuhkan</h3>
            <p>Pilih posisi yang sesuai dengan kemampuanmu.</p>
        </div>

        @forelse ($post->roleRequirements as $role)

            @php
                $alreadyApplied = in_array(
                    $role->role_requirement_id,
                    $appliedRoleIds
                );

                $deadlinePassed = $post->deadline < today()->toDateString();

                $quotaFull = $post->filled_quota >= $post->quota;

                $canApply = $role->slot_status === 'Open'
                    && !$alreadyApplied
                    && !$deadlinePassed
                    && !$quotaFull;
            @endphp

            <div class="position_card">

                <div class="position_header">
                    <div>
                        <h4>{{ $role->required_role }}</h4>
                        <span class="position_status
                            {{ strtolower($role->slot_status) }}">
                            {{ $role->slot_status }}
                        </span>
                    </div>
                </div>

                <div class="position_description">
                    <p><strong>Skill yang Dibutuhkan:</strong></p>
                    <p>{{ $role->required_skill }}</p>
                </div>

                <div class="portfolio_info">
                    <i class='bx bx-file'></i>

                    @if ($role->portfolio_requirement)
                        Portfolio wajib disertakan.
                    @else
                        Portfolio tidak diwajibkan.
                    @endif
                </div>

                <div class="position_action">

                    @if ($alreadyApplied)
                        <button class="apply_button disabled" disabled>
                            <i class='bx bx-check-circle'></i>
                            Sudah Diajukan
                        </button>

                    @elseif ($role->slot_status !== 'Open')
                        <button class="apply_button disabled" disabled>
                            Posisi Tidak Tersedia
                        </button>

                    @elseif ($deadlinePassed)
                        <button class="apply_button disabled" disabled>
                            Deadline Terlewat
                        </button>

                    @elseif ($quotaFull)
                        <button class="apply_button disabled" disabled>
                            Kuota Penuh
                        </button>

                    @else
                        <form
                            action="{{ route('mahasiswa.competitions.apply', $post->post_id) }}"
                            method="POST"
                        >
                            @csrf

                            <input
                                type="hidden"
                                name="role_requirement_id"
                                value="{{ $role->role_requirement_id }}"
                            >

                            <button type="submit" class="apply_button">
                                Ajukan Posisi Ini
                                <i class='bx bx-right-arrow-alt'></i>
                            </button>
                        </form>
                    @endif

                </div>

            </div>

        @empty
            <div class="empty_state">
                <i class='bx bx-briefcase'></i>
                <p>Belum ada posisi yang tersedia untuk lowongan ini.</p>
            </div>
        @endforelse

    </div>

</div>
@endsection