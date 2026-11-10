<!DOCTYPE html>
<html lang="sk">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="refresh" content="3">
    <title>@yield('title', 'Mestský Bazén - Informačný Systém')</title>

    <!-- Bootstrap CSS (Local) -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>

<body>
    <!-- Hlavná navigácia (zdieľaná pre všetky stránky) -->
    <nav id="navigation" class="navbar navbar-expand-lg sticky-top">
        <a class="navbar-brand d-flex flex-row" href="{{ url('/') }}">
            <img id="logo" src="{{ asset('img/logo.png') }}" alt="Logo" width="45" height="45" class="me-2 align-text"
                onerror="this.style.display='none'">
            <div class="d-flex flex-column justify-content-between" style="height: 45px;">
                <span id="poolName" class="lh-1"><strong>Mestský Bazén</strong></span>
                <span id="name2ln">Informačný Systém</span>
            </div>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item me-3 ms-5"><a class="nav-link" href="{{ route('overview') }}">Prehľad</a></li>
                <li class="nav-item me-3"><a class="nav-link" href="{{ route('courses.index') }}">Kurzy</a></li>
                <li class="nav-item me-3"><a class="nav-link" href="#">Cenník</a></li>
                <li class="nav-item me-3"><a class="nav-link" href="#">Otváracie Hodiny</a></li>
            </ul>
        </div>

        <button onclick="window.location='{{ route('login.view') }}'" class="btn">Prihlásiť sa</button>
        <button onclick="window.location='{{ route('login.view') }}#registerPart'" id="register"
            class="btn btn-outline-light">Registrácia</button>
    </nav>

    <!-- Telo konkrétnej podstránky -->
    <div>
        @yield('content')
    </div>

    <!-- Bootstrap JS Bundle s Popperom -->
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>

</html>