<aside class="main-sidebar sidebar-dark-primary elevation-4">

    {{-- Brand (garis pemisah ada di CSS: .brand-link border-bottom) --}}
    <a href="{{ route('dashboard') }}" class="brand-link">
        <img src="{{ asset('mahasiswa/images/logo-forces.png') }}" alt="Logo FORCES IPB" class="brand-logo">
        <span class="brand-text">
            <span class="brand-title">Klinik Prestasi</span>
            <span class="brand-sub">FORCES IPB</span>
        </span>
    </a>

    {{-- Sidebar --}}
    <div class="sidebar">

        {{-- Profil admin (garis pemisah ada di CSS: .sidebar-user border-bottom) --}}
        <div class="sidebar-user">
            <span class="sidebar-user__avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
            <span class="sidebar-user__info">
                <span class="sidebar-user__name">{{ auth()->user()->name }}</span>
                <span class="sidebar-user__role">Administrator</span>
            </span>
        </div>

        {{-- Sidebar Menu --}}
        <nav class="mt-2">
            <ul
                class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu"
                data-accordion="false"
            >

                <li class="nav-header">Main</li>

                {{-- DASHBOARD --}}
                <li class="nav-item">
                    <a
                        href="{{ route('dashboard') }}"
                        class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                    >
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>


                <li class="nav-header">Management</li>

                {{-- USER MANAGEMENT --}}
                @php
                    $userManagementRoutes = [
                        'users.*',
                        'profiles.*',
                    ];

                    $isUserManagementActive = request()->routeIs(...$userManagementRoutes);
                @endphp

                <li class="nav-item has-treeview {{ $isUserManagementActive ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-users"></i>
                        <p>
                            User Management
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">

                        {{-- USERS --}}
                        <li class="nav-item">
                            <a
                                href="{{ route('users.index') }}"
                                class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
                            >
                                <i class="far fa-circle nav-icon"></i>
                                <p>Users</p>
                            </a>
                        </li>

                        {{-- STUDENT PROFILES --}}
                        <li class="nav-item">
                            <a
                                href="{{ route('profiles.index') }}"
                                class="nav-link {{ request()->routeIs('profiles.*') ? 'active' : '' }}"
                            >
                                <i class="far fa-circle nav-icon"></i>
                                <p>Student Profiles</p>
                            </a>
                        </li>

                    </ul>
                </li>


                {{-- MASTER DATA --}}
                @php
                    $masterDataRoutes = [
                        'faculties.*',
                        'majors.*',
                        'batches.*',
                        'mentors.*',
                    ];

                    $isMasterDataActive = request()->routeIs(...$masterDataRoutes);
                @endphp

                <li class="nav-item has-treeview {{ $isMasterDataActive ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-database"></i>
                        <p>
                            Master Data
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a
                                href="{{ route('faculties.index') }}"
                                class="nav-link {{ request()->routeIs('faculties.*') ? 'active' : '' }}"
                            >
                                <i class="far fa-circle nav-icon"></i>
                                <p>Faculties</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a
                                href="{{ route('majors.index') }}"
                                class="nav-link {{ request()->routeIs('majors.*') ? 'active' : '' }}"
                            >
                                <i class="far fa-circle nav-icon"></i>
                                <p>Majors</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a
                                href="{{ route('batches.index') }}"
                                class="nav-link {{ request()->routeIs('batches.*') ? 'active' : '' }}"
                            >
                                <i class="far fa-circle nav-icon"></i>
                                <p>Batches</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a
                                href="{{ route('mentors.index') }}"
                                class="nav-link {{ request()->routeIs('mentors.*') ? 'active' : '' }}"
                            >
                                <i class="far fa-circle nav-icon"></i>
                                <p>Mentors</p>
                            </a>
                        </li>

                    </ul>
                </li>


                {{-- COMPETITION MANAGEMENT --}}
                @php
                    $competitionRoutes = [
                        'competitions.*',
                        'posts.*',
                        'role_requirements.*',
                        'responses.*',
                        'teams.*',
                    ];

                    $isCompetitionActive = request()->routeIs(...$competitionRoutes);
                @endphp

                <li class="nav-item has-treeview {{ $isCompetitionActive ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-trophy"></i>
                        <p>
                            Competition Management
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a
                                href="{{ route('competitions.index') }}"
                                class="nav-link {{ request()->routeIs('competitions.*') ? 'active' : '' }}"
                            >
                                <i class="far fa-circle nav-icon"></i>
                                <p>Competitions</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a
                                href="{{ route('posts.index') }}"
                                class="nav-link {{ request()->routeIs('posts.*') ? 'active' : '' }}"
                            >
                                <i class="far fa-circle nav-icon"></i>
                                <p>Posts</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a
                                href="{{ route('role_requirements.index') }}"
                                class="nav-link {{ request()->routeIs('role_requirements.*') ? 'active' : '' }}"
                            >
                                <i class="far fa-circle nav-icon"></i>
                                <p>Role Requirements</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a
                                href="{{ route('responses.index') }}"
                                class="nav-link {{ request()->routeIs('responses.*') ? 'active' : '' }}"
                            >
                                <i class="far fa-circle nav-icon"></i>
                                <p>Responses</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a
                                href="{{ route('teams.index') }}"
                                class="nav-link {{ request()->routeIs('teams.*') ? 'active' : '' }}"
                            >
                                <i class="far fa-circle nav-icon"></i>
                                <p>Teams</p>
                            </a>
                        </li>

                    </ul>
                </li>


                <li class="nav-header">Mentoring</li>

                {{-- MENTORING MANAGEMENT --}}
                <li class="nav-item">
                    <a
                        href="{{ route('mentoring_requests.index') }}"
                        class="nav-link {{ request()->routeIs('mentoring_requests.*') ? 'active' : '' }}"
                    >
                        <i class="nav-icon fas fa-chalkboard-teacher"></i>
                        <p>Mentoring Requests</p>
                    </a>
                </li>


                {{-- LOGOUT --}}
                <li class="nav-item sidebar-logout">
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="nav-link">
                            <i class="nav-icon fas fa-sign-out-alt"></i>
                            <p>Logout</p>
                        </button>
                    </form>
                </li>

            </ul>
        </nav>

    </div>
</aside>
