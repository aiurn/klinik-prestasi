<aside class="main-sidebar sidebar-dark-primary elevation-4">

    {{-- Brand Logo --}}
    <a href="{{ route('dashboard') }}" class="brand-link">
        <span class="brand-text font-weight-light">
            <b>Klinik Prestasi</b>
        </span>
    </a>

    {{-- Sidebar --}}
    <div class="sidebar">

        {{-- User Panel --}}
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img
                    src="{{ asset('assets/img/profile.jpg') }}"
                    class="img-circle elevation-2"
                    alt="User Image"
                >
            </div>

            <div class="info">
                <a href="#" class="d-block">
                    {{ auth()->user()->username }}
                </a>
                <small class="text-light">Administrator</small>
            </div>
        </div>

        {{-- Sidebar Menu --}}
        <nav class="mt-2">
            <ul
                class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu"
                data-accordion="false"
            >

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


                {{-- USER MANAGEMENT --}}
                @php
                    $userManagementRoutes = [
                        'users.*',
                        'profiles.*',
                    ];

                    $isUserManagementActive = request()->routeIs(...$userManagementRoutes);
                @endphp

                <li class="nav-item has-treeview {{ $isUserManagementActive ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ $isUserManagementActive ? 'active' : '' }}">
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
                    <a href="#" class="nav-link {{ $isMasterDataActive ? 'active' : '' }}">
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
                    <a href="#" class="nav-link {{ $isCompetitionActive ? 'active' : '' }}">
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
                <li class="nav-item mt-3">
                    <a
                        href="#"
                        class="nav-link"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                    >
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>Logout</p>
                    </a>

                    <form
                        id="logout-form"
                        action="{{ route('logout') }}"
                        method="POST"
                        style="display: none;"
                    >
                        @csrf
                    </form>
                </li>

            </ul>
        </nav>

    </div>
</aside>
