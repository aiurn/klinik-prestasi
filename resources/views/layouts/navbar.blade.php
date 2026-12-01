<header class="top-header">
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    {{-- Kiri: tombol buka/tutup sidebar --}}
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button" aria-label="Toggle sidebar">
          <i class="fas fa-bars"></i>
        </a>
      </li>
    </ul>

    {{-- Kanan: akun yang sedang login + logout --}}
    <div class="navbar-nav ml-auto ms-auto align-items-center">
      <div class="navbar-user">
        <span class="navbar-user__avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
        <span class="navbar-user__text d-none d-sm-flex">
          <span class="navbar-user__name">{{ auth()->user()->name }}</span>
          <span class="navbar-user__role">Administrator</span>
        </span>
      </div>

      <form action="{{ route('logout') }}" method="POST" class="m-0">
        @csrf
        <button type="submit" class="navbar-logout">
          <i class="fas fa-sign-out-alt"></i>
          <span class="d-none d-sm-inline">Logout</span>
        </button>
      </form>
    </div>
  </nav>
</header>
