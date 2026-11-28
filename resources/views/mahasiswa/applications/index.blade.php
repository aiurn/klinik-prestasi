@extends('mahasiswa.layouts.main')

@section('title', 'Riwayat Pengajuan')
@section('breadcrumb', 'Riwayat Pengajuan')

@section('content')
<div class="page_content">

    <div class="history_heading">
        <div>
            <h2>Riwayat Pengajuan</h2>
            <p>Pantau perkembangan pengajuan kompetisi yang pernah kamu kirim.</p>
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="history_stats">

        <div class="history_stat_card">
            <div class="history_stat_icon blue">
                <i class='bx bx-file'></i>
            </div>
            <div>
                <h3>{{ $totalPengajuan ?? 0 }}</h3>
                <p>Total Pengajuan</p>
            </div>
        </div>

        <div class="history_stat_card">
            <div class="history_stat_icon orange">
                <i class='bx bx-time-five'></i>
            </div>
            <div>
                <h3>{{ $pending ?? 0 }}</h3>
                <p>Menunggu</p>
            </div>
        </div>

        <div class="history_stat_card">
            <div class="history_stat_icon green">
                <i class='bx bx-check-circle'></i>
            </div>
            <div>
                <h3>{{ $accepted ?? 0 }}</h3>
                <p>Diterima</p>
            </div>
        </div>

        <div class="history_stat_card">
            <div class="history_stat_icon red">
                <i class='bx bx-x-circle'></i>
            </div>
            <div>
                <h3>{{ $rejected ?? 0 }}</h3>
                <p>Ditolak</p>
            </div>
        </div>

    </div>

    {{-- Tabel Riwayat --}}
    <div class="history_table_card">

        <div class="history_table_heading">
            <h3>Daftar Pengajuan</h3>
            <span>{{ $pengajuan->total() }} pengajuan</span>
        </div>

        <div class="table_responsive">
            <table class="history_table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kompetisi</th>
                        <th>Posisi</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                        <th>Detail</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pengajuan as $item)
                        <tr>
                            <td>{{ $pengajuan->firstItem() + $loop->index }}</td>

                            <td>
                                <strong>
                                    {{ $item->post?->competition?->competition_name ?? 'Kompetisi tidak tersedia' }}
                                </strong>
                            </td>

                            <td>
                                {{ $item->roleRequirement?->required_role ?? '-' }}
                            </td>

                            <td>
                                {{ $item->response_date
                                    ? \Carbon\Carbon::parse($item->response_date)->format('d M Y')
                                    : '-' }}
                            </td>

                            <td>
                                @if ($item->status === 'Pending')
                                    <span class="status_badge pending">Menunggu</span>
                                @elseif ($item->status === 'Accepted')
                                    <span class="status_badge accepted">Diterima</span>
                                @elseif ($item->status === 'Rejected')
                                    <span class="status_badge rejected">Ditolak</span>
                                @else
                                    <span class="status_badge">{{ $item->status }}</span>
                                @endif
                            </td>

                            <td>
                                @if ($item->post)
                                    <a href="{{ route('mahasiswa.competitions.show', $item->post->post_id) }}"
                                       class="history_detail_link">
                                        Lihat <i class='bx bx-right-arrow-alt'></i>
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="history_empty">
                                    <i class='bx bx-file-blank'></i>
                                    <h3>Belum Ada Pengajuan</h3>
                                    <p>Kamu belum pernah mengajukan diri pada lowongan kompetisi.</p>
                                    <a href="{{ route('mahasiswa.competitions.index') }}">
                                        Jelajahi Kompetisi
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pengajuan->hasPages())
            <div class="history_pagination">
                {{ $pengajuan->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
