
@extends('mahasiswa.layouts.main')

@section('title', 'Rekrutmen Saya')
@section('breadcrumb', 'Rekrutmen Saya')

@section('content')
<div class="page_content">

    <div class="mentoring_heading">
        <div>
            <h2>Rekrutmen Saya</h2>
            <p>Kelola postingan rekrutmen dan pantau mahasiswa yang mendaftar ke tim kamu.</p>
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

    <div style="display: flex; justify-content: flex-end; margin-bottom: 20px;">
        <a href="{{ route('mahasiswa.posts.create') }}"
           class="mentoring_submit_button"
           style="text-decoration: none;">
            <i class="bx bx-plus"></i>
            Buat Rekrutmen
        </a>
    </div>

    @forelse($posts as $post)
        <div class="mentoring_form_card" style="margin-bottom: 20px;">

            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 15px; flex-wrap: wrap;">

                <div>
                    <h3 style="margin-bottom: 6px;">
                        {{ $post->competition->competition_name ?? 'Kompetisi tidak tersedia' }}
                    </h3>

                    <p style="color: #777; margin-bottom: 5px;">
                        <i class="bx bx-calendar"></i>
                        Deadline:
                        {{ \Carbon\Carbon::parse($post->deadline)->format('d M Y') }}
                    </p>

                    <p style="color: #777; margin-bottom: 0;">
                        <i class="bx bx-calendar-check"></i>
                        Diposting:
                        {{ \Carbon\Carbon::parse($post->post_date)->format('d M Y') }}
                    </p>
                </div>

                <span style="
                    background: {{ $post->deadline < today() ? '#fce8e6' : '#e8f5e9' }};
                    color: {{ $post->deadline < today() ? '#c62828' : '#2e7d32' }};
                    padding: 7px 12px;
                    border-radius: 20px;
                    font-size: 12px;
                    font-weight: 600;
                ">
                    {{ $post->deadline < today() ? 'Deadline Berakhir' : 'Rekrutmen Dibuka' }}
                </span>

            </div>

            <div style="margin-top: 18px;">
                <p style="font-weight: 600; margin-bottom: 10px;">
                    Statistik Rekrutmen
                </p>

                <div class="mentoring_form_grid">

                    <div class="mentoring_form_group">
                        <div style="background: #fff8e1; padding: 15px; border-radius: 10px;">
                            <p style="color: #9a7200; font-size: 13px; margin-bottom: 5px;">
                                Menunggu Review
                            </p>
                            <h2 style="color: #d69e00; margin: 0;">
                                {{ $post->pending_count }}
                            </h2>
                        </div>
                    </div>

                    <div class="mentoring_form_group">
                        <div style="background: #e8f5e9; padding: 15px; border-radius: 10px;">
                            <p style="color: #388e3c; font-size: 13px; margin-bottom: 5px;">
                                Diterima
                            </p>
                            <h2 style="color: #2e7d32; margin: 0;">
                                {{ $post->accepted_count }}
                            </h2>
                        </div>
                    </div>

                    <div class="mentoring_form_group">
                        <div style="background: #ffebee; padding: 15px; border-radius: 10px;">
                            <p style="color: #c62828; font-size: 13px; margin-bottom: 5px;">
                                Ditolak
                            </p>
                            <h2 style="color: #c62828; margin: 0;">
                                {{ $post->rejected_count }}
                            </h2>
                        </div>
                    </div>

                </div>
            </div>

            <div style="
                display: flex;
                justify-content: space-between;
                gap: 15px;
                flex-wrap: wrap;
                margin-top: 18px;
                padding-top: 15px;
                border-top: 1px solid #eee;
            ">

                <div>
                    <p style="color: #777; font-size: 13px; margin-bottom: 5px;">
                        Kuota Anggota Tambahan
                    </p>

                    <strong>
                        {{ $post->filled_quota }} / {{ $post->quota }} terisi
                    </strong>

                    <p style="color: #777; font-size: 12px; margin-top: 4px;">
                        Sisa {{ max(0, $post->quota - $post->filled_quota) }} posisi
                    </p>
                </div>

                <div>
                    <p style="color: #777; font-size: 13px; margin-bottom: 5px;">
                        Posisi yang Dibuka
                    </p>

                    <strong>
                        {{ $post->roleRequirements->count() }} posisi
                    </strong>
                </div>

            </div>

            <a href="{{ route('mahasiswa.posts.show', $post->post_id) }}"
            class="mentoring_submit_button"
            style="text-decoration: none;">
                <i class="bx bx-detail"></i>
                Tinjau Rekrutmen
            </a>
        </div>

    @empty

        <div class="mentoring_form_card" style="text-align: center; padding: 45px 20px;">

            <i class="bx bx-folder-open"
               style="font-size: 55px; color: #aaa;"></i>

            <h3 style="margin-top: 12px;">
                Belum Ada Postingan Rekrutmen
            </h3>

            <p style="color: #777; margin-top: 8px;">
                Kamu belum membuat postingan untuk mencari anggota tim.
            </p>

            <a href="{{ route('mahasiswa.posts.create') }}"
               class="mentoring_submit_button"
               style="display: inline-block; text-decoration: none; margin-top: 15px;">
                <i class="bx bx-plus"></i>
                Buat Postingan Pertama
            </a>

        </div>

    @endforelse

    <div style="margin-top: 20px;">
        {{ $posts->links() }}
    </div>

</div>
@endsection
