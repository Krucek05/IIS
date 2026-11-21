@extends('layouts.app')

@section('title', 'Správa používateľov - Mestský Bazén')

@section('content')
    <h1 class="fw-bold mb-1">Správa používateľov</h1>
    <p class="text-secondary mb-4">Používatelia, oprávnenia a prevádzkové údaje mestského bazéna.</p>

    @if ($errors->any())
        <div class="alert alert-danger mb-4" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4 align-items-start">
        <div class="{{ $editingUser || request()->boolean('create') ? 'col-lg-8' : 'col-12' }}">
            <div class="shadow-sm border rounded-3 py-4 px-4 bg-white my-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="fw-bold mb-1">Používatelia a roly</h4>
                        <p class="text-secondary small m-0">Načítaných používateľov: {{ $users->count() }}</p>
                    </div>
                    <a href="{{ route('admin.users.index', array_filter(['role' => request('role'), 'create' => 1])) }}"
                        class="btn btn-primary px-3 py-2 fw-semibold">
                        + Pridať používateľa
                    </a>
                </div>

                <form method="GET" action="{{ route('admin.users.index') }}" class="mb-3">
                    <label class="form-label fw-bold small mb-1">Hľadať podľa role</label>
                    <div class="d-flex gap-2">
                        <select name="role" class="form-select">
                            <option value="">Všetci používatelia</option>
                            <option value="instructor" @selected(request('role') === 'instructor')>Inštruktor / plavčík</option>
                            <option value="admin" @selected(request('role') === 'admin')>Administrátor</option>
                            <option value="customer" @selected(request('role') === 'customer')>Zákazník</option>
                        </select>
                        <button type="submit" class="btn btn-outline-primary px-3 py-2 fw-semibold">Filtrovať</button>
                    </div>
                </form>

                <div class="table-responsive border rounded-3 overflow-hidden">
                    <table class="table custom-table align-middle">
                        <thead>
                            <tr>
                                <th scope="col">Používateľ</th>
                                <th scope="col">Rola</th>
                                <th scope="col">Stav</th>
                                <th scope="col">Akcie</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $user->first_name }} {{ $user->last_name }}</div>
                                        <div class="text-secondary small">{{ $user->email }}</div>
                                    </td>
                                    <td>
                                        {{ match ($user->role) {
                                            'admin' => 'Administrátor',
                                            'instructor' => 'Inštruktor / plavčík',
                                            'customer' => 'Zákazník',
                                            default => $user->role,
                                        } }}
                                    </td>
                                    <td>
                                        @if ($user->is_active)
                                            <span class="badge-status-success">Aktívny</span>
                                        @else
                                            <span class="badge-status-neutral">Neaktívny</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.users.index', array_filter(['role' => request('role'), 'edit' => $user->id])) }}"
                                            class="fw-semibold text-decoration-none" style="color: #0882a7;">
                                            Upraviť
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-3">Používatelia nie sú zadaní.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <p class="text-secondary small mt-3 mb-0">Deaktivácia zablokuje prihlásenie. História vstupov a prihlásení zostane zachovaná.</p>
            </div>
        </div>

        @if ($editingUser || request()->boolean('create'))
            <div class="col-lg-4" id="userFormPanel">
                <div class="shadow-sm border rounded-3 py-4 px-4 bg-white my-4">
                    <h4 class="fw-bold mb-1">{{ $editingUser ? 'Upraviť používateľa' : 'Pridať používateľa' }}</h4>
                    <p class="text-secondary small mb-3">Polia označené * sú povinné.</p>

                    <form method="POST" action="{{ $editingUser ? route('admin.users.update', $editingUser) : route('admin.users.store') }}">
                        @csrf
                        @if ($editingUser)
                            @method('PATCH')
                        @endif

                        <div class="row mb-3">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label for="userFirstName" class="form-label fw-bold small">Meno *</label>
                                <input type="text" name="first_name" id="userFirstName" class="form-control" value="{{ old('first_name', $editingUser?->first_name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="userLastName" class="form-label fw-bold small">Priezvisko *</label>
                                <input type="text" name="last_name" id="userLastName" class="form-control" value="{{ old('last_name', $editingUser?->last_name) }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="userEmail" class="form-label fw-bold small">E-mail *</label>
                            <input type="email" name="email" id="userEmail" class="form-control" placeholder="meno@email.cz" value="{{ old('email', $editingUser?->email) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="userPhone" class="form-label fw-bold small">Telefón (voliteľné)</label>
                            <input type="tel" name="phone" id="userPhone" class="form-control" placeholder="+420 777 123 456" value="{{ old('phone', $editingUser?->phone) }}">
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label for="userRole" class="form-label fw-bold small">Rola *</label>
                                <select name="role" id="userRole" class="form-select" required>
                                    <option value="admin" @selected(old('role', $editingUser?->role) === 'admin')>Administrátor</option>
                                    <option value="instructor" @selected(old('role', $editingUser?->role ?? 'instructor') === 'instructor')>Inštruktor / plavčík</option>
                                    <option value="customer" @selected(old('role', $editingUser?->role) === 'customer')>Zákazník</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="userStatus" class="form-label fw-bold small">Stav *</label>
                                <select name="is_active" id="userStatus" class="form-select" required>
                                    <option value="1" @selected((string) old('is_active', $editingUser ? ($editingUser->is_active ? '1' : '0') : '1') === '1')>Aktívny</option>
                                    <option value="0" @selected((string) old('is_active', $editingUser ? ($editingUser->is_active ? '1' : '0') : '1') === '0')>Neaktívny</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="userPassword" class="form-label fw-bold small">{{ $editingUser ? 'Nové heslo (voliteľné)' : 'Heslo *' }}</label>
                            <input type="password" name="password" id="userPassword" class="form-control" autocomplete="new-password" @required(! $editingUser)>
                            <div class="form-text small">{{ $editingUser ? 'Nechajte prázdne, ak heslo nechcete meniť. Aspoň 8 znakov.' : 'Aspoň 8 znakov.' }}</div>
                        </div>
                        <div class="mb-4">
                            <label for="userPasswordConfirmation" class="form-label fw-bold small">{{ $editingUser ? 'Potvrdenie nového hesla' : 'Potvrdenie hesla *' }}</label>
                            <input type="password" name="password_confirmation" id="userPasswordConfirmation" class="form-control" autocomplete="new-password" @required(! $editingUser)>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-3 py-2 fw-semibold">{{ $editingUser ? 'Uložiť zmeny' : 'Pridať' }}</button>
                            <a href="{{ route('admin.users.index', array_filter(['role' => request('role')])) }}" class="btn btn-outline-secondary px-3 py-2 fw-semibold">Zrušiť</a>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
@endsection
