<nav class="navbar">

    {{-- BAGIAN KIRI: TOGGLE DAN JUDUL HALAMAN --}}
    <div class="logo_item">

        <button type="button" class="sidebar_toggle" id="sidebarToggle"
                aria-label="Buka/tutup menu" aria-controls="sidebar" aria-expanded="true">
            <i class="bx bx-menu"></i>
        </button>

        <div class="page_heading">
            <h5>@yield('title', 'Dashboard')</h5>

            <div class="breadcrumb">
                <span>Beranda</span>
                <i class="bx bx-chevron-right"></i>
                <span>@yield('breadcrumb', 'Dashboard')</span>
            </div>
        </div>

    </div>


    {{-- BAGIAN KANAN: NOTIFIKASI DAN PROFIL --}}
    <div class="navbar_content">

        {{-- NOTIFIKASI --}}
        {{-- <a href="#" class="notification_icon" title="Notifikasi">
            <i class="bx bx-bell"></i>
            <span class="notification_badge"></span>
        </a> --}}

        {{-- PROFIL MAHASISWA --}}
        <a href="{{ route('mahasiswa.profile.edit') }}" class="profile_info" title="Profil Saya">

            <div class="profile_icon">
                <i class="bx bx-user-circle"></i>
            </div>

            <div class="profile_text">
                <span class="profile_name">
                    {{ auth()->user()->name }}
                </span>

                <span class="profile_role">
                    Mahasiswa
                </span>
            </div>
        </a>

    </div>
</nav>
