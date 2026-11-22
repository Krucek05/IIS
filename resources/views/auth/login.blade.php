@extends('layouts.app')

@section('title', 'Prihlásenie a Registrácia - Mestský Bazén')

@section('content')
    <h1 class="fw-bold mb-1">Váš účet v mestskom bazéne</h1>
    <p class="text-secondary mb-4">Prihláste sa na nákup vstupov, prihlásenie do kurzov a správu svojho profilu.</p>

    @if ($errors->any())
        <div class="alert alert-danger mb-4">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div id="primaryPart" class="row g-4 align-items-stretch">
        <!-- login part -->
        <div id="loginPart" class="col-lg-5">
            <div class="shadow-sm border rounded-3 py-4 px-4 bg-white h-100 d-flex flex-column justify-content-between">
                <div>
                    <h4 class="fw-bold mb-1">Prihlásenie</h4>
                    <p class="text-secondary small mb-3">Použite e-mail a heslo svojho účtu.</p>
                    <p class="text-secondary small mb-4">Polia označené * sú povinné. Ostatné polia sú voliteľné.</p>
                    
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="loginEmail" class="form-label fw-bold small mb-1">E-mail *</label>
                            <input type="email" name="email" class="form-control" id="loginEmail" placeholder="jana.novakova@email.cz" value="{{ old('first_name') ? '' : old('email') }}" required>
                        </div>
                        <div class="mb-4">
                            <label for="loginPassword" class="form-label fw-bold small mb-1">Heslo *</label>
                            <input type="password" name="password" class="form-control" id="loginPassword" placeholder="••••••••" required>
                        </div>
                        <div class="d-flex align-items-center mb-4 gap-3 flex-wrap">
                            <button type="submit" class="btn btn-primary px-3 py-2 fw-semibold">Prihlásiť sa</button>
                            <a href="#regMeno" class="text-decoration-none small fw-semibold" style="color: #0882a7;">Nemáte účet? Zaregistrujte sa</a>
                        </div>
                    </form>
                </div>

                <div class="rounded-3 p-3 small info-banner-soft mt-3">
                    <p class="m-0">Z bezpečnostných dôvodov budete po 20 minútach nečinnosti automaticky odhlásení.</p>
                </div>
            </div>
        </div>

        <!-- register part -->
        <div id="registerPart" class="col-lg-7">
            <div class="shadow-sm border rounded-3 py-4 px-4 bg-white h-100">
                <h4 class="fw-bold mb-1">Registrácia zákazníka</h4>
                <p class="text-secondary small mb-3">Vytvorenie účtu je bezplatné. Vyžadujeme len údaje potrebné na evidenciu vstupov a kurzov.</p>
                <p class="text-secondary small mb-4">Polia označené * sú povinné. Ostatné polia sú voliteľné.</p>
                
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="regMeno" class="form-label fw-bold small mb-1">Meno *</label>
                            <input type="text" name="first_name" class="form-control" id="regMeno" placeholder="Jana" value="{{ old('first_name') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="regPriezvisko" class="form-label fw-bold small mb-1">Priezvisko *</label>
                            <input type="text" name="last_name" class="form-control" id="regPriezvisko" placeholder="Nováková" value="{{ old('last_name') }}" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="regEmail" class="form-label fw-bold small mb-1">E-mail *</label>
                        <input type="email" name="email" class="form-control" id="regEmail" placeholder="jana.novakova@email.cz" aria-describedby="emailHelpReg" value="{{ old('first_name') ? old('email') : '' }}" required>
                        <div id="emailHelpReg" class="form-text text-secondary small">E-mail budete používať na prihlásenie.</div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="regPassword" class="form-label fw-bold small mb-1">Heslo *</label>
                            <input type="password" name="password" class="form-control" id="regPassword" placeholder="••••••••" aria-describedby="passwordHelpReg" required>
                            <div id="passwordHelpReg" class="form-text text-secondary small">Aspoň 8 znakov.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="regPasswordConfirmation" class="form-label fw-bold small mb-1">Zopakujte heslo *</label>
                            <input type="password" name="password_confirmation" class="form-control" id="regPasswordConfirmation" placeholder="••••••••" required>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="regTelefon" class="form-label fw-bold small mb-1">Telefón (voliteľné)</label>
                        <input type="tel" name="phone" class="form-control" id="regTelefon" placeholder="+420 777 123 456" aria-describedby="telHelpReg" value="{{ old('phone') }}">
                        <div id="telHelpReg" class="form-text text-secondary small">Na kontaktovanie pri zmene termínu kurzu.</div>
                    </div>
                    
                    <p class="text-secondary small mb-4">Po registrácii získate zákaznícky účet. Svoje kontaktné údaje môžete neskôr upraviť v profile.</p>
                    
                    <button type="submit" class="btn btn-primary px-3 py-2 fw-semibold">Zaregistrovať sa</button>
                </form>
            </div>
        </div>
    </div>
@endsection
