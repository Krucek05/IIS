<!DOCTYPE html>
<html lang="sk">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Mestský Bazén - Informačný Systém')</title>

    <!-- bootstrap css local -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <!-- custom css -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    @stack('styles')
</head>

<body>
    <!-- main navigation -->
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
                <span class="me-3 small text-secondary">
                    <strong class="text-dark">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</strong> ·
                    {{ match(auth()->user()->role) {
                        'admin' => 'Administrátor',
                        'instructor' => 'Inštruktor / plavčík',
                        'customer' => 'Zákazník',
                        default => auth()->user()->role,
                    } }}
                </span>
                <form method="POST" action="{{ route('logout') }}" class="d-inline m-0">
                    @csrf
                    <button type="submit" class="btn btn-link text-decoration-none p-0 fw-semibold" style="color: #0882a7; font-size: 15px;">Odhlásiť sa</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-link text-decoration-none p-0 me-3 fw-semibold" style="color: #0882a7; font-size: 15px;">Prihlásiť sa</a>
                <a href="{{ route('register.show') }}" class="btn btn-outline-primary px-3 py-2 fw-semibold">Registrácia</a>
            @endauth
        </div>
    </nav>

    @auth
    <!-- sub navigation -->
    <div class="sub-nav bg-white border-bottom">
        <div class="d-flex gap-2">
            @if (auth()->user()->role === 'customer')
                <a class="nav-link {{ request()->routeIs('customer.*') ? 'active' : '' }}"
                   href="{{ route('customer.history') }}">Moje vstupy</a>
                <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}"
                   href="{{ route('courses.index') }}">Kurzy</a>
            @endif
            @if (auth()->user()->role === 'instructor')
                <a class="nav-link {{ request()->routeIs('overview') || request()->routeIs('instructor.overview') ? 'active' : '' }}"
                   href="{{ route('overview') }}">Denný prehľad</a>
                <a class="nav-link {{ request()->routeIs('instructor.courses.*') ? 'active' : '' }}"
                   href="{{ route('instructor.courses.index') }}">Správa kurzov</a>
                <a class="nav-link {{ request()->routeIs('instructor.attendance.*') ? 'active' : '' }}"
                   href="{{ route('instructor.attendance.index') }}">Dochádzka</a>
            @endif
            @if (auth()->user()->role === 'admin')
                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                   href="{{ route('admin.users.index') }}">Používatelia</a>
                <a class="nav-link {{ request()->routeIs('admin.pools.*') ? 'active' : '' }}"
                   href="{{ route('admin.pools.index') }}">Bazény a lístky</a>
            @endif
            <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}"
               href="{{ route('profile.show') }}">Môj profil</a>
        </div>
    </div>
    @endauth

    <!-- content body -->
    <div class="site-content">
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

    <!-- bootstrap js bundle -->
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>

</html>
