<!DOCTYPE html>
<html lang="sk">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Mestský Bazén - Informačný Systém')</title>

    <!-- Bootstrap CSS (Local) -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    @stack('styles')
</head>

<body>
    <!-- Hlavná navigácia (zdieľaná pre všetky stránky) -->
    <nav id="navigation" class="navbar navbar-expand-lg sticky-top">
        <a class="navbar-brand d-flex flex-row" href="{{ url('/') }}">
            <img id="logo" src="{{ asset('img/logo.png') }}" alt="Logo" width="45" height="45" class="me-2 align-text"
                onerror="this.style.display='none'">
            <div class="d-flex flex-column justify-content-between brand-title-wrap">
                <span id="poolName" class="lh-1"><strong>Mestský Bazén</strong></span>
                <span id="name2ln">Informačný Systém</span>
            </div>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item me-3 ms-5">
                    <a class="nav-link {{ request()->routeIs('overview') ? 'active fw-bold' : '' }}" href="{{ route('overview') }}">Prehľad bazéna</a>
                </li>
                <li class="nav-item me-3">
                    <a class="nav-link {{ request()->routeIs('courses.*') ? 'active fw-bold' : '' }}" href="{{ route('courses.index') }}">Kurzy</a>
                </li>
                <li class="nav-item me-3">
                    <a class="nav-link" href="{{ route('overview') }}#informacie">Cenník &amp; hodiny</a>
                </li>
            </ul>
        </div>

        <div class="d-flex align-items-center">
            @auth
                <span class="me-3 text-secondary small">
                    <strong>{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</strong>
                    <span class="badge bg-secondary ms-1">{{ auth()->user()->role }}</span>
                </span>
                <form method="POST" action="{{ route('logout') }}" class="d-inline m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-secondary">Odhlásiť sa</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary px-3 fw-semibold">Prihlásiť / Registrovať</a>
            @endauth
        </div>
    </nav>

    @auth
    <div class="bg-white border-bottom px-4 py-2 mb-4">
        <ul class="nav nav-pills gap-2">
            @if (auth()->user()->role === 'customer')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('customer.*') ? 'active' : 'text-secondary' }}"
                       href="{{ route('customer.history') }}">Moje vstupy</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : 'text-secondary' }}"
                       href="{{ route('courses.index') }}">Kurzy</a>
                </li>
            @endif
            @if (auth()->user()->role === 'instructor' || auth()->user()->role === 'admin')
                <li class="nav-item"><a class="nav-link text-secondary" href="#">Denný prehľad</a></li>
                <li class="nav-item"><a class="nav-link text-secondary" href="#">Správa kurzov</a></li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('instructor.attendance.*') ? 'active' : 'text-secondary' }}"
                       href="{{ route('instructor.attendance.index') }}">Dochádzka</a>
                </li>
            @endif
            @if (auth()->user()->role === 'admin')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : 'text-secondary' }}"
                       href="{{ route('admin.users.index') }}">Používatelia</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.pools.*') ? 'active' : 'text-secondary' }}"
                       href="{{ route('admin.pools.index') }}">Bazény a lístky</a>
                </li>
            @endif
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : 'text-secondary' }}"
                   href="{{ route('profile.show') }}">Môj profil</a>
            </li>
        </ul>
    </div>
    @endauth

    <!-- Telo konkrétnej podstránky -->
    <div>
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <!-- Bootstrap JS Bundle s Popperom -->
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>

</html>
