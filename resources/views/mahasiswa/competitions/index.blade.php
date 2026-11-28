@extends('mahasiswa.layouts.main')

@section('title', 'Semua Kompetisi')
@section('breadcrumb', 'Semua Kompetisi')

@section('content')
<div class="page_content">

    {{-- Page Heading --}}
    <div class="catalog_heading">
        <div>
            <h2>Semua Kompetisi</h2>
            <p>Temukan peluang kompetisi dan posisi yang sesuai dengan kemampuanmu.</p>
        </div>
    </div>

    {{-- Search and Filter --}}
    <div class="catalog_filter">
        <form action="{{ route('mahasiswa.competitions.index') }}" method="GET">

            <div class="search_box">
                <i class='bx bx-search'></i>
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama kompetisi..."
                >
            </div>

            <div class="filter_controls">

                <select name="cluster">
                    <option value="">Semua Cluster</option>

                    @foreach ($clusters as $item)
                        <option value="{{ $item }}"
                            {{ $cluster == $item ? 'selected' : '' }}>
                            {{ $item }}
                        </option>
                    @endforeach
                </select>

                <select name="sort">
                    <option value="latest" {{ $sort == 'latest' ? 'selected' : '' }}>
                        Terbaru
                    </option>
                    <option value="deadline" {{ $sort == 'deadline' ? 'selected' : '' }}>
                        Deadline Terdekat
                    </option>
                </select>

                <button type="submit" class="filter_button">
                    <i class='bx bx-filter-alt'></i>
                    Terapkan
                </button>

            </div>
        </form>
    </div>

    {{-- Result Information --}}
    <div class="catalog_result">
        <p>
            Menampilkan
            <strong>{{ $competitions->firstItem() ?? 0 }}–{{ $competitions->lastItem() ?? 0 }}</strong>
            dari
            <strong>{{ $competitions->total() }}</strong>
            lowongan tersedia
        </p>
    </div>

    {{-- Competition Cards --}}
    <div class="catalog_grid">

        @forelse ($competitions as $post)

            <div class="catalog_card">

                <div class="catalog_card_top">
                    <span class="catalog_cluster">
                        {{ $post->competition?->cluster ?? 'Umum' }}
                    </span>

                    <span class="catalog_available">
                        <i class='bx bx-check-circle'></i>
                        Tersedia
                    </span>
                </div>

                <div class="catalog_card_body">

                    <h3>
                        {{ $post->competition?->competition_name ?? 'Kompetisi' }}
                    </h3>

                    <p class="catalog_description">
                        {{ \Illuminate\Support\Str::limit(
                            $post->description ?: 'Belum ada deskripsi lowongan.',
                            120
                        ) }}
                    </p>

                    <div class="catalog_information">

                        <div>
                            <i class='bx bx-calendar'></i>
                            <span>
                                Deadline:
                                {{ \Carbon\Carbon::parse($post->deadline)->format('d M Y') }}
                            </span>
                        </div>

                        <div>
                            <i class='bx bx-user'></i>
                            <span>
                                Sisa kuota:
                                {{ max(0, $post->quota - $post->filled_quota) }} orang
                            </span>
                        </div>

                    </div>

                </div>

                <div class="catalog_card_footer">
                    <a href="{{ route('mahasiswa.competitions.show', $post->post_id) }}">
                        Lihat Detail
                        <i class='bx bx-right-arrow-alt'></i>
                    </a>
                </div>

            </div>

        @empty

            <div class="catalog_empty">
                <i class='bx bx-search-alt'></i>
                <h3>Kompetisi Tidak Ditemukan</h3>
                <p>
                    Belum ada lowongan yang sesuai dengan pencarian atau filter kamu.
                </p>

                <a href="{{ route('mahasiswa.competitions.index') }}">
                    Reset Pencarian
                </a>
            </div>

        @endforelse

    </div>

    {{-- Pagination --}}
    @if ($competitions->hasPages())
        <div class="catalog_pagination">
            {{ $competitions->links() }}
        </div>
    @endif

</div>
@endsection
