@extends('layouts.app')

@section('title', 'Môj profil - Mestský Bazén')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <h1 class="fw-bold mb-1">Môj profil</h1>
            <p class="text-secondary mb-4">Kontaktné údaje použité pri registrácii do kurzov.</p>

            @if ($errors->any())
                <div class="alert alert-danger mb-4" role="alert">
                    Zmeny neboli uložené. Opravte zvýraznené polia; vyplnené údaje zostali zachované.
                </div>
            @endif

            <div class="shadow-sm border rounded-3 py-4 px-4 bg-white my-4">
                <p class="text-secondary small mb-4">Polia označené * sú povinné. Ostatné polia sú voliteľné.</p>

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="profileFirstName" class="form-label fw-bold small">Meno *</label>
                            <input
                                type="text"
                                name="first_name"
                                id="profileFirstName"
                                class="form-control @error('first_name') is-invalid @enderror"
                                value="{{ old('first_name', $user->first_name) }}"
                                required
                            >
                            @error('first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="profileLastName" class="form-label fw-bold small">Priezvisko *</label>
                            <input
                                type="text"
                                name="last_name"
                                id="profileLastName"
                                class="form-control @error('last_name') is-invalid @enderror"
                                value="{{ old('last_name', $user->last_name) }}"
                                required
                            >
                            @error('last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="profileEmail" class="form-label fw-bold small">E-mail *</label>
                        <input
                            type="email"
                            name="email"
                            id="profileEmail"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $user->email) }}"
                            placeholder="meno@email.cz"
                            required
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="profilePhone" class="form-label fw-bold small">Telefón (voliteľné)</label>
                        <input
                            type="tel"
                            name="phone"
                            id="profilePhone"
                            class="form-control @error('phone') is-invalid @enderror"
                            value="{{ old('phone', $user->phone) }}"
                            placeholder="+420 777 123 456"
                        >
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr class="my-4">

                    <div class="mb-3">
                        <label for="profilePassword" class="form-label fw-bold small">Nové heslo (voliteľné)</label>
                        <input
                            type="password"
                            name="password"
                            id="profilePassword"
                            class="form-control @error('password') is-invalid @enderror"
                            autocomplete="new-password"
                        >
                        <div class="form-text text-secondary small">Nechajte prázdne, ak heslo nechcete meniť. Aspoň 8 znakov.</div>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="profilePasswordConfirmation" class="form-label fw-bold small">Potvrdenie nového hesla</label>
                        <input
                            type="password"
                            name="password_confirmation"
                            id="profilePasswordConfirmation"
                            class="form-control @error('password_confirmation') is-invalid @enderror"
                            autocomplete="new-password"
                        >
                        @error('password_confirmation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary px-3 py-2 fw-semibold">Uložiť profil</button>
                </form>
            </div>
        </div>
    </div>
@endsection
