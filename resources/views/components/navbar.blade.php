<header id="header" class="header fixed-top bg-white shadow-lg">
    <div class="container-fluid container-xl d-flex align-items-center justify-content-between">

        <!-- Logo -->
        <a href="{{ url('/') }}" class="d-flex align-items-center text-decoration-none">
            <img src="{{ asset('img/pntl.png') }}" alt="PNTL" style="width: 60px; height: auto; margin-right: 10px;">
            <h1 class="h4 m-0 fw-bold text-dark">
                <span class="text-primary">PNTL</span>
            </h1>
        </a>

        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('baranda') ? 'active' : '' }}" href="{{ route('baranda') }}">Baranda</a>
                    </li>
                    <li class="nav-item">
  <a class="nav-link {{ request()->routeIs('informasaun') ? 'active' : '' }}" href="{{ route('informasaun') }}">Informasaun</a>
</li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('kontaktu') ? 'active' : '' }}" href="{{ route('kontaktu') }}">Kontaktu</a>
                    </li>
                     <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('perfil') ? 'active' : '' }}" href="{{ route('perfil') }}">Perfil</a>
                    </li>
                </ul>
              <a class="btn btn-primary ms-lg-3" href="{{ url('/admin/login') }}">Login</a>

            </div>
        </nav>
    </div>
</header>
