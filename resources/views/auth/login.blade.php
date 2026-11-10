@extends('layouts.app')

@section('title', 'Prihlásenie a Registrácia - Mestský Bazén')

@section('content')
    <h1 class="mb-3">Váš účet v mestskom bazéne.</h1>
    <p class="text-secondary mb-4">Prihláste sa na nákup vstupov, prihlásenie do kurzov a správu svojho profilu.</p>

    <div id="primaryPart" class="row g-4">
        <!-- Login Part -->
        <div id="loginPart" class="col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">
                    <h4 class="card-title fw-bold mb-1">Prihlásenie</h4>
                    <p class="text-secondary small mb-3">Použite e-mail a heslo svojho účtu.</p>
                    <p class="text-secondary small mb-4">Polia označené * sú povinné. Ostatné polia sú voliteľné.</p>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="loginEmail" class="form-label fw-bold small">E-mail *</label>
                            <input type="email"
                                   name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   id="loginEmail"
                                   placeholder="jana.novakova@email.cz"
                                   value="{{ old('email') }}"
                                   required
                                   autocomplete="email">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="loginPassword" class="form-label fw-bold small">Heslo *</label>
                            <input type="password"
                                   name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   id="loginPassword"
                                   placeholder="••••••••"
                                   required
                                   autocomplete="current-password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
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
                                <input type="text"
                                       name="first_name"
                                       class="form-control @error('first_name') is-invalid @enderror"
                                       id="regMeno"
                                       placeholder="Jana"
                                       value="{{ old('first_name') }}"
                                       required>
                                @error('first_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="regPriezvisko" class="form-label fw-bold small">Priezvisko *</label>
                                <input type="text"
                                       name="last_name"
                                       class="form-control @error('last_name') is-invalid @enderror"
                                       id="regPriezvisko"
                                       placeholder="Nováková"
                                       value="{{ old('last_name') }}"
                                       required>
                                @error('last_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="regEmail" class="form-label fw-bold small">E-mail *</label>
                            <input type="email"
                                   name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   id="regEmail"
                                   placeholder="jana.novakova@email.cz"
                                   aria-describedby="emailHelpReg"
                                   value="{{ old('email') }}"
                                   required>
                            <div id="emailHelpReg" class="form-text small">E-mail budete používať na prihlásenie.</div>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label for="regPassword" class="form-label fw-bold small">Heslo *</label>
                                <input type="password"
                                       name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       id="regPassword"
                                       placeholder="••••••••"
                                       aria-describedby="passwordHelpReg"
                                       required>
                                <div id="passwordHelpReg" class="form-text small">Aspoň 8 znakov.</div>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="regPasswordConfirmation" class="form-label fw-bold small">Potvrdenie hesla *</label>
                                <input type="password"
                                       name="password_confirmation"
                                       class="form-control @error('password_confirmation') is-invalid @enderror"
                                       id="regPasswordConfirmation"
                                       placeholder="••••••••"
                                       required>
                                @error('password_confirmation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="regTelefon" class="form-label fw-bold small">Telefón (voliteľné)</label>
                            <input type="tel"
                                   name="phone"
                                   class="form-control @error('phone') is-invalid @enderror"
                                   id="regTelefon"
                                   placeholder="+420 777 123 456"
                                   aria-describedby="telHelpReg"
                                   value="{{ old('phone') }}">
                            <div id="telHelpReg" class="form-text small">Na kontaktovanie pri zmene termínu kurzu.</div>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <p class="text-secondary small mb-4">Po registrácii získate zákaznícky účet. Svoje kontaktné údaje môžete neskôr upraviť v profile.</p>

                        <button type="submit" class="btn btn-primary px-4">Zaregistrovať sa</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
