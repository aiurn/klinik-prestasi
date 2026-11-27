<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link">
        {{-- <img src="" alt="logo sekolah" class="brand-image img-circle elevation-3"> --}}
        <span class="brand-text font-weight-light">Template</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ asset('assets/img/profile.jpg') }}" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block">{{ auth()->user()->username }}</a>
            </div>
        </div>

        <!-- SidebarSearch Form -->
        <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
                <input class="form-control form-control-sidebar" type="search" placeholder="Search"
                    aria-label="Search">
                <div class="input-group-append">
                    <button class="btn btn-sidebar">
                        <i class="fas fa-search fa-fw"></i>
                    </button>
                </div>
            </div>
        </div>

        @php
            $getUserRole = Auth::user()->roles->first()->name;
            $findDashboard = 'dashboard-'. $getUserRole;
        @endphp

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
            with font-awesome or any other icon font library -->
                <li class="nav-item">
                    <a href="{{ route($findDashboard) }}"
                        class="nav-link {{ request()->routeIs($findDashboard) ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li>

                @if (Auth::user()->hasRole('admin'))
                    <li
                        class="nav-item has-treeview {{ Str::startsWith(Route::currentRouteName(), ['user', 'role', 'logout', 'position']) ? 'menu-open' : '' }}">
                        <a href=""
                            class="nav-link {{ Str::startsWith(Route::currentRouteName(), ['user', 'role', 'logout', 'position']) ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users-line"></i>
                            <p>
                                User Management
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            {{-- USERS --}}
                            <li class="nav-item">
                                <a href="{{ route('user.index') }}"
                                    class="nav-link {{ request()->routeIs('user*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>
                                        Users
                                    </p>
                                </a>
                            </li>

                            {{-- ROLES --}}
                            <li class="nav-item">
                                <a href="{{ route('role.index') }}"
                                    class="nav-link {{ request()->routeIs('role*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>
                                        Roles
                                    </p>
                                </a>
                            </li>

                            {{-- POSITION --}}
                            <li class="nav-item">
                                <a href="{{ route('position.index') }}"
                                    class="nav-link {{ request()->routeIs('position*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>
                                        Positions
                                    </p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

                @if (Auth::user()->hasRole('admin'))
                    <li
                        class="nav-item has-treeview {{ Str::startsWith(Route::currentRouteName(), ['location', 'asset', 'type', 'task', 'tool']) ? 'menu-open' : '' }}">
                        <a href=""
                            class="nav-link {{ Str::startsWith(Route::currentRouteName(), ['location', 'asset', 'type', 'task', 'tool']) ? 'active' : '' }}">
                            <i class="nav-icon fa-solid fa-boxes-stacked"></i>
                            <p>
                                Data Master
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            {{-- ASSET --}}
                            <li class="nav-item">
                                <a href="{{ route('asset.index') }}"
                                    class="nav-link {{ request()->routeIs('asset*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Asset</p>
                                </a>
                            </li>

                            {{-- LOCATIONS --}}
                            <li class="nav-item">
                                <a href="{{ route('location.index') }}"
                                    class="nav-link {{ request()->routeIs('location*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>
                                        Location Asset
                                    </p>
                                </a>
                            </li>

                            {{-- ASSET TYPE --}}
                            <li class="nav-item">
                                <a href="{{ route('type.index') }}"
                                    class="nav-link {{ request()->routeIs('type*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Asset Type</p>
                                </a>
                            </li>


                            {{-- TASK --}}
                            <li class="nav-item">
                                <a href="{{ route('task.index') }}"
                                    class="nav-link {{ request()->routeIs('task*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Task</p>
                                </a>
                            </li>

                            {{-- TOOL --}}
                            <li class="nav-item">
                                <a href="{{ route('tool.index') }}"
                                    class="nav-link {{ request()->routeIs('tool*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Tool</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

                @if (Auth::user()->hasAnyRole(['admin', 'manager']))
                    <li
                        class="nav-item has-treeview {{ Str::startsWith(Route::currentRouteName(), ['preventive-maintenance', 'corrective-maintenance']) ? 'menu-open' : '' }}">
                        <a href=""
                            class="nav-link {{ Str::startsWith(Route::currentRouteName(), ['preventive-maintenance', 'corrective-maintenance']) ? 'active' : '' }}">
                            <i class="nav-icon fa-solid fa-screwdriver-wrench"></i>
                            <p>
                                Maintenance
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            {{-- CORRECTIVE MAINTENANCE --}}
                            <li class="nav-item">
                                <a href="{{ route('corrective-maintenance.index') }}"
                                    class="nav-link {{ request()->routeIs('corrective-maintenance*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Corrective</p>
                                </a>
                            </li>

                            {{-- PREVENTIVE MAINTENANCE --}}
                            <li class="nav-item">
                                <a href="{{ route('preventive-maintenance.index') }}"
                                    class="nav-link {{ request()->routeIs('preventive-maintenance*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Preventive</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

                @if (Auth::user()->hasRole('technician'))
                    <li
                        class="nav-item has-treeview {{ Str::startsWith(Route::currentRouteName(), ['preventive-report', 'corrective-report']) ? 'menu-open' : '' }}">
                        <a href=""
                            class="nav-link {{ Str::startsWith(Route::currentRouteName(), ['preventive-report', 'corrective-report']) ? 'active' : '' }}">
                            <i class="nav-icon fa-solid fa-flag"></i>
                            <p>
                                Report
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            {{-- CORRECTIVE REPORT --}}
                            <li class="nav-item">
                                <a href="{{ route('corrective-report.index') }}"
                                    class="nav-link {{ request()->routeIs('corrective-report*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Corrective</p>
                                </a>
                            </li>

                            {{-- PREVENTIVE REPORT --}}
                            <li class="nav-item">
                                <a href="{{ route('preventive-report.index') }}"
                                    class="nav-link {{ request()->routeIs('preventive-report*') ? 'active' : '' }}">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Preventive</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                @endif

                {{-- LOGOUT --}}
                <li class="nav-item">
                    <a href="{{ route('logout') }}" class="nav-link" onclick="logout(event)">
                        <i class="fa-solid fa-right-from-bracket nav-icon"></i>
                        <p>
                            Logout
                        </p>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>

@push('scripts')
    <script>
        function logout(event) {
            event.preventDefault();
            Swal.fire({
                    title: "Keluar?",
                    showDenyButton: true,
                    confirmButtonText: "Ya, keluar!",
                    denyButtonText: `Tidak`
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('logout-form').submit();
                    } else if (result.isDenied) {
                        Swal.fire({
                            title: "Tidak jadi keluar",
                            icon: "warning",
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true,
                        });
                    }
                });
        }
    </script>
@endpush
