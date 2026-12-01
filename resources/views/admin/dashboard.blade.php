@extends('layouts.main')

@section('container')
<div class="container-fluid">

    @include('alert.alert-message')

    <div class="page-heading">
        <h2>Halo, {{ auth()->user()->name }} 👋</h2>
        <p>Ringkasan aktivitas Klinik Prestasi UKM FORCES IPB hari ini.</p>
    </div>

    {{-- STATISTIK --}}
    <div class="row">
        <div class="col-6 col-lg-3 mb-3">
            <a href="{{ route('users.index') }}" class="stat-card">
                <span class="stat-card__icon"><i class="fas fa-user-graduate"></i></span>
                <span>
                    <div class="stat-card__value">{{ $stats['students'] }}</div>
                    <div class="stat-card__label">Mahasiswa terdaftar</div>
                </span>
            </a>
        </div>

        <div class="col-6 col-lg-3 mb-3">
            <a href="{{ route('posts.index') }}" class="stat-card">
                <span class="stat-card__icon green"><i class="fas fa-bullhorn"></i></span>
                <span>
                    <div class="stat-card__value">{{ $stats['open_posts'] }}</div>
                    <div class="stat-card__label">Rekrutmen terbuka</div>
                </span>
            </a>
        </div>

        <div class="col-6 col-lg-3 mb-3">
            <a href="{{ route('teams.index') }}" class="stat-card">
                <span class="stat-card__icon violet"><i class="fas fa-users"></i></span>
                <span>
                    <div class="stat-card__value">{{ $stats['teams'] }}</div>
                    <div class="stat-card__label">Tim terbentuk</div>
                </span>
            </a>
        </div>

        <div class="col-6 col-lg-3 mb-3">
            <a href="{{ route('mentoring_requests.index') }}" class="stat-card">
                <span class="stat-card__icon amber"><i class="fas fa-chalkboard-teacher"></i></span>
                <span>
                    <div class="stat-card__value">{{ $stats['new_mentoring'] }}</div>
                    <div class="stat-card__label">Mentoring baru diajukan</div>
                </span>
            </a>
        </div>
    </div>

    <div class="row">
        {{-- PERMINTAAN MENTORING TERBARU --}}
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-primary">
                    <h4><i class="fas fa-clock"></i> Permintaan Mentoring Terbaru</h4>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-primary">
                                <tr>
                                    <th>Kompetisi</th>
                                    <th>Tahap</th>
                                    <th>Mentor</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($latestMentoring as $item)
                                    <tr>
                                        <td>{{ $item->team?->competition?->competition_name ?? '-' }}</td>
                                        <td>{{ $item->competition_stage }}</td>
                                        <td>{{ $item->mentor?->name ?? 'Belum ditugaskan' }}</td>
                                        <td>
                                            <span class="status-pill {{ $item->mentoring_status === 'Closed' ? 'closed' : ($item->mentoring_status === 'Diajukan' ? '' : 'searching') }}">
                                                {{ $item->mentoring_status }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('mentoring_requests.show', $item->mentoring_request_id) }}"
                                               class="btn btn-sm btn-outline-primary">Detail</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            Belum ada permintaan mentoring.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- BEBAN MENTOR --}}
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-primary">
                    <h4><i class="fas fa-user-tie"></i> Beban Mentor</h4>
                </div>

                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse ($mentorLoad as $mentor)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>{{ $mentor->name }}</span>
                                <span class="status-pill {{ $mentor->active_requests_count ? '' : 'closed' }}">
                                    {{ $mentor->active_requests_count }} aktif
                                </span>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted py-4">
                                Belum ada mentor.
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>

            @if ($stats['pending_responses'] > 0)
                <a href="{{ route('responses.index') }}" class="stat-card">
                    <span class="stat-card__icon amber"><i class="fas fa-inbox"></i></span>
                    <span>
                        <div class="stat-card__value">{{ $stats['pending_responses'] }}</div>
                        <div class="stat-card__label">Lamaran menunggu keputusan</div>
                    </span>
                </a>
            @endif
        </div>
    </div>
</div>
@endsection
