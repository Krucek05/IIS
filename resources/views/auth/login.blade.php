@extends('layouts.app')

@section('title', 'Prihlásenie a Registrácia - Mestský Bazén')

@section('content')
    <h1 class="mb-3">Váš účet v mestskom bazéne.</h1>
    <p class="text-secondary mb-4">Prihláste sa na nákup vstupov, prihlásenie do kurzov a správu svojho profilu.</p>

    {{-- Zobrazenie chybových hlásení --}}
    @if ($errors->any())
        <div class="alert alert-danger mb-4">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div id="primaryPart" class="row g-4">
        <!-- Login Part -->
        <div id="liginPart" class="col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">
                    <h4 class="card-title fw-bold mb-1">Prihlásenie</h4>
                    <p class="text-secondary small mb-3">Použite e-mail a heslo svojho účtu.</p>
                    <p class="text-secondary small mb-4">Polia označené * sú povinné. Ostatné polia sú voliteľné.</p>
                    
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="loginEmail" class="form-label fw-bold small">E-mail *</label>
                            <input type="email" name="email" class="form-control" id="loginEmail" placeholder="jana.novakova@email.cz" value="{{ old('email') }}" required>
                        </div>
                        <div class="mb-4">
                            <label for="loginPassword" class="form-label fw-bold small">Heslo *</label>
                            <input type="password" name="password" class="form-control" id="loginPassword" placeholder="••••••••" required>
                        </div>
                        <button type="submit" class="btn btn-primary px-4 me-3 mb-4">Prihlásiť sa</button>
                        
                        <div class="alert small border-0" role="alert" style="background-color: #e9f5f9; color: #3568a3;">
                            Z bezpečnostných dôvodov budete po 20 minútach nečinnosti automaticky odhlásení.
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Register Part -->
        <div id="registerPart" class="col-lg-7">
            <div class="card shadow-sm h-100 border-0">
                <div class="card-body p-4 p-md-5">
                    <h4 class="card-title fw-bold mb-1">Registrácia zákazníka</h4>
                    <p class="text-secondary small mb-3">Vytvorenie účtu je bezplatné. Vyžadujeme len údaje potrebné na evidenciu vstupov a kurzov.</p>
                    <p class="text-secondary small mb-4">Polia označené * sú povinné. Ostatné polia sú voliteľné.</p>
                    
                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label for="regMeno" class="form-label fw-bold small">Meno *</label>
                                <input type="text" name="first_name" class="form-control" id="regMeno" placeholder="Jana" value="{{ old('first_name') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="regPriezvisko" class="form-label fw-bold small">Priezvisko *</label>
                                <input type="text" name="last_name" class="form-control" id="regPriezvisko" placeholder="Nováková" value="{{ old('last_name') }}" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="regEmail" class="form-label fw-bold small">E-mail *</label>
                            <input type="email" name="email" class="form-control" id="regEmail" placeholder="jana.novakova@email.cz" aria-describedby="emailHelpReg" value="{{ old('email') }}" required>
                            <div id="emailHelpReg" class="form-text small">E-mail budete používať na prihlásenie.</div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label for="regPassword" class="form-label fw-bold small">Heslo *</label>
                                <input type="password" name="password" class="form-control" id="regPassword" placeholder="••••••••" aria-describedby="passwordHelpReg" required>
                                <div id="passwordHelpReg" class="form-text small">Aspoň 8 znakov.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="regPasswordConfirmation" class="form-label fw-bold small">Zopakujte heslo *</label>
                                <input type="password" name="password_confirmation" class="form-control" id="regPasswordConfirmation" placeholder="••••••••" required>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="regTelefon" class="form-label fw-bold small">Telefón (voliteľné)</label>
                            <input type="tel" name="phone" class="form-control" id="regTelefon" placeholder="+420 777 123 456" aria-describedby="telHelpReg" value="{{ old('phone') }}">
                            <div id="telHelpReg" class="form-text small">Na kontaktovanie pri zmene termínu kurzu.</div>
                        </div>
                        
                        <p class="text-secondary small mb-4">Po registrácii získate zákaznícky účet. Svoje kontaktné údaje môžete neskôr upraviť v profile.</p>
                        
                        <button type="submit" class="btn btn-primary px-4">Zaregistrovať sa</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

