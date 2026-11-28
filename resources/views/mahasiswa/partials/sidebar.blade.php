<nav class="sidebar">
    <div class="menu_content">

        {{-- BRAND ORGANISASI --}}
        <div class="sidebar_brand">

            <div class="brand_logo">
                <img
                    src="{{ asset('mahasiswa/images/logo-forces.png') }}"
                    alt="Logo FORCES IPB"
                >
            </div>

            <div class="brand_text">
                <h3>KLINIK PRESTASI</h3>
                <span>FORCES IPB</span>
            </div>

        </div>

        {{-- MENU UTAMA --}}
        <ul class="menu_items">

            <div class="menu_title">Menu Utama</div>

            {{-- DASHBOARD --}}
            <li class="item">
                <a href="{{ route('mahasiswa.dashboard') }}"
                   class="nav_link {{ request()->routeIs('mahasiswa.dashboard') ? 'active' : '' }}">

                    <span class="navlink_icon">
                        <i class="bx bx-home-alt"></i>
                    </span>

                    <span class="navlink">Dashboard</span>
                </a>
            </li>

            {{-- KOMPETISI --}}
            @php
                $kompetisiAktif = request()->routeIs('mahasiswa.competitions.*');
            @endphp

            <li class="item">
                <div class="nav_link submenu_item">
                    <span class="navlink_icon">
                        <i class="bx bx-trophy"></i>
                    </span>

                    <span class="navlink">Kompetisi</span>

                    <i class="bx bx-chevron-right arrow-left"></i>
                </div>

                <ul class="menu_items submenu">
                    <a href="{{ route('mahasiswa.competitions.index') }}"
                    class="nav_link sublink {{ request()->routeIs('mahasiswa.competitions.index') ? 'active' : '' }}">
                        <span>Semua Kompetisi</span>
                    </a>
                </ul>
                
            </li>

            <li class="item">
                <a href="{{ route('mahasiswa.applications.index') }}"
                class="nav_link {{ request()->routeIs('mahasiswa.applications.*') ? 'active' : '' }}">

                    <span class="navlink_icon">
                        <i class="bx bx-history"></i>
                    </span>

                    <span class="navlink">Riwayat Pengajuan</span>
                </a>
            </li>

            {{-- TIM --}}
            <li class="item">
                <div class="nav_link submenu_item">
                    <span class="navlink_icon">
                        <i class="bx bx-group"></i>
                    </span>

                    <span class="navlink">Tim</span>

                    <i class="bx bx-chevron-right arrow-left"></i>
                </div>

                <ul class="menu_items submenu">
                    <a href="#" class="nav_link sublink">
                        Cari Teman Tim
                    </a>

                    <a href="#" class="nav_link sublink">
                        Tim Saya
                    </a>
                </ul>
            </li>

            {{-- AKTIVITAS --}}
            <li class="item">
                <div class="nav_link submenu_item">
                    <span class="navlink_icon">
                        <i class="bx bx-file"></i>
                    </span>

                    <span class="navlink">Aktivitas</span>

                    <i class="bx bx-chevron-right arrow-left"></i>
                </div>

                <ul class="menu_items submenu">
                    <a href="#" class="nav_link sublink">
                        Respons Saya
                    </a>

                    <a href="#" class="nav_link sublink">
                        Mentoring
                    </a>
                </ul>
            </li>

        </ul>


        {{-- PENGATURAN AKUN --}}
        <ul class="menu_items">

            <div class="menu_title">Akun</div>

            {{-- PROFIL --}}
            <li class="item">
                <a href="#" class="nav_link">
                    <span class="navlink_icon">
                        <i class="bx bx-user"></i>
                    </span>

                    <span class="navlink">Profil Saya</span>
                </a>
            </li>

        </ul>


        {{-- EXPAND / COLLAPSE SIDEBAR --}}
        <div class="bottom_content">

            <div class="bottom expand_sidebar">
                <span>Expand</span>
                <i class="bx bx-log-in"></i>
            </div>

            <div class="bottom collapse_sidebar">
                <span>Collapse</span>
                <i class="bx bx-log-out"></i>
            </div>

        </div>

    </div>
</nav>
