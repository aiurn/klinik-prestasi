@extends('mahasiswa.layouts.main')

@section('title', 'Permintaan Mentoring')
@section('breadcrumb', 'Permintaan Mentoring')

@section('content')
<div class="page_content">

    <div class="mentoring_heading">
        <div>
            <h2>Permintaan Mentoring</h2>
            <p>Ajukan pendampingan untuk membantu tim mencapai target kompetisi.</p>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="mentoring_alert success">
            <i class='bx bx-check-circle'></i>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mentoring_alert error">
            <i class='bx bx-error-circle'></i>
            {{ session('error') }}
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

    {{-- Formulir Permintaan --}}
    <div class="mentoring_form_card">
        <div class="mentoring_section_heading">
            <div class="mentoring_section_icon">
                <i class='bx bx-edit'></i>
            </div>
            <div>
                <h3>Ajukan Permintaan Baru</h3>
                <p>Lengkapi informasi kebutuhan mentoring timmu.</p>
            </div>
        </div>

        @if ($timSaya->isNotEmpty())

            <form action="{{ route('mahasiswa.mentoring.store') }}" method="POST">
                @csrf

                <div class="mentoring_form_grid">

                    <div class="mentoring_form_group">
                        <label for="team_id">Tim Kompetisi</label>

                        <select name="team_id" id="team_id" required>
                            <option value="">Pilih tim</option>

                            @foreach ($timSaya as $team)
                                <option value="{{ $team->team_id }}"
                                    {{ old('team_id') == $team->team_id ? 'selected' : '' }}>
                                    {{ $team->competition?->competition_name ?? 'Kompetisi tidak tersedia' }}
                                    (Tim #{{ $team->team_id }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mentoring_form_group">
                        <label for="competition_stage">Tahapan Kompetisi</label>

                        <input
                            type="text"
                            name="competition_stage"
                            id="competition_stage"
                            value="{{ old('competition_stage') }}"
                            placeholder="Contoh: Penyusunan Proposal"
                            maxlength="100"
                            required
                        >
                    </div>

                    <div class="mentoring_form_group">
                        <label for="deadline">Deadline Kompetisi</label>

                        <input
                            type="date"
                            name="deadline"
                            id="deadline"
                            value="{{ old('deadline') }}"
                            min="{{ today()->format('Y-m-d') }}"
                            required
                        >
                    </div>

                    <div class="mentoring_form_group full_width">
                        <label for="notes">Catatan Kebutuhan Mentoring</label>

                        <textarea
                            name="notes"
                            id="notes"
                            rows="4"
                            placeholder="Jelaskan kebutuhan, kendala, atau hal yang ingin didiskusikan bersama mentor..."
                        >{{ old('notes') }}</textarea>
                    </div>

                </div>

                <div class="mentoring_form_footer">
                    <button type="submit" class="mentoring_submit_button">
                        <i class='bx bx-send'></i>
                        Kirim Permintaan
                    </button>
                </div>
            </form>

        @else

            <div class="mentoring_no_team">
                <i class='bx bx-group'></i>
                <h4>Belum Ada Tim Aktif</h4>
                <p>
                    Kamu perlu bergabung dengan tim kompetisi terlebih dahulu
                    sebelum mengajukan mentoring.
                </p>
                <a href="{{ route('mahasiswa.teams.index') }}">
                    Lihat Tim Saya
                </a>
            </div>

        @endif
    </div>

    {{-- Riwayat Permintaan --}}
    <div class="mentoring_history_card">

        <div class="mentoring_section_heading">
            <div class="mentoring_section_icon">
                <i class='bx bx-history'></i>
            </div>
            <div>
                <h3>Riwayat Permintaan</h3>
                <p>Daftar permintaan mentoring yang pernah diajukan timmu.</p>
            </div>
        </div>

        <div class="mentoring_history_list">

            @forelse ($permintaan as $item)

                <div class="mentoring_history_item">

                    <div class="mentoring_history_content">
                        <div class="mentoring_history_top">
                            <h4>
                                {{ $item->team?->competition?->competition_name ?? 'Kompetisi tidak tersedia' }}
                            </h4>

                            @if ($item->mentoring_status === 'Diajukan')
                                <span class="mentoring_status submitted">
                                    Diajukan
                                </span>
                            @elseif ($item->mentoring_status === 'Sedang dicarikan mentor')
                                <span class="mentoring_status searching">
                                    Sedang dicarikan mentor
                                </span>
                            @elseif ($item->mentoring_status === 'Closed')
                                <span class="mentoring_status closed">
                                    Closed
                                </span>
                            @else
                                <span class="mentoring_status">
                                    {{ $item->mentoring_status }}
                                </span>
                            @endif
                        </div>

                        <div class="mentoring_history_details">
                            <span>
                                <i class='bx bx-flag'></i>
                                {{ $item->competition_stage }}
                            </span>

                            <span>
                                <i class='bx bx-calendar'></i>
                                Deadline:
                                {{ \Carbon\Carbon::parse($item->deadline)->format('d M Y') }}
                            </span>

                            <span>
                                <i class='bx bx-user'></i>
                                Mentor:
                                {{ $item->mentor ? 'Sudah ditugaskan' : 'Belum ditugaskan' }}
                            </span>
                        </div>

                        @if ($item->notes)
                            <p class="mentoring_notes">
                                {{ $item->notes }}
                            </p>
                        @endif
                    </div>

                </div>

            @empty

                <div class="mentoring_empty">
                    <i class='bx bx-file-blank'></i>
                    <h4>Belum Ada Permintaan</h4>
                    <p>Permintaan mentoring yang kamu kirim akan muncul di sini.</p>
                </div>

            @endforelse

        </div>

        @if ($permintaan->hasPages())
            <div class="mentoring_pagination">
                {{ $permintaan->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
