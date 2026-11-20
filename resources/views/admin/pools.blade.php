@extends('layouts.app')

@section('title', 'Správa bazénov - Mestský Bazén')

@section('content')
    <h1 class="fw-bold mb-1">Správa bazénov</h1>
    <p class="text-secondary mb-4">Bazény, kapacity a prevádzkové nastavenia.</p>

    <!-- pool management -->
    <div class="shadow-sm border rounded-3 py-4 px-4 bg-white my-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="fw-bold mb-1">Bazény</h4>
                <p class="text-secondary small m-0">Načítaných bazénov: {{ $pools->count() }}</p>
            </div>
            <button class="btn btn-outline-primary px-3 py-2 fw-semibold"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#addPool">
                + Pridať bazén
            </button>
        </div>

        <div class="collapse mb-4" id="addPool">
            <form method="POST" action="{{ route('admin.pools.store') }}" class="border rounded-3 p-3 bg-light">
                @csrf
                <h6 class="fw-bold mb-3">Nový bazén</h6>
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label for="newPoolName" class="form-label fw-bold small">Názov *</label>
                        <input type="text" name="name" id="newPoolName" class="form-control" value="{{ old('name') }}" required>
                    </div>
                    <div class="col-md-2">
                        <label for="newPoolType" class="form-label fw-bold small">Typ *</label>
                        <select name="type" id="newPoolType" class="form-select" required>
                            <option value="indoor" @selected(old('type') === 'indoor')>Krytý (indoor)</option>
                            <option value="outdoor" @selected(old('type') === 'outdoor')>Vonkajší (outdoor)</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="newPoolCapacity" class="form-label fw-bold small">Kapacita *</label>
                        <input type="number" name="capacity" id="newPoolCapacity" class="form-control" min="1" value="{{ old('capacity') }}" required>
                    </div>
                    <div class="col-md-2">
                        <label for="newPoolTemp" class="form-label fw-bold small">Teplota (°C)</label>
                        <input type="number" step="0.1" name="water_temperature" id="newPoolTemp" class="form-control" value="{{ old('water_temperature') }}">
                    </div>
                    <div class="col-md-2">
                        <label for="newPoolActive" class="form-label fw-bold small">Stav *</label>
                        <select name="is_active" id="newPoolActive" class="form-select">
                            <option value="1" selected>Aktívny</option>
                            <option value="0">Neaktívny</option>
                        </select>
                    </div>
                    <div class="col-md-12 d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-3 py-2 fw-semibold">Pridať</button>
                        <button type="button" class="btn btn-outline-secondary px-3 py-2 fw-semibold" data-bs-toggle="collapse" data-bs-target="#addPool">Zrušiť</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="table-responsive border rounded-3 overflow-hidden">
            <table class="table custom-table align-middle">
                <thead>
                    <tr>
                        <th>Názov</th>
                        <th>Typ</th>
                        <th>Kapacita</th>
                        <th>Teplota vody</th>
                        <th>Stav</th>
                        <th>Akcia</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pools as $pool)
                        <tr>
                            <td>{{ $pool->name }}</td>
                            <td>{{ $pool->type === 'indoor' ? 'Krytý' : 'Vonkajší' }}</td>
                            <td>
                                @if ($pool->isFull())
                                    <span class="badge-status-danger">{{ $pool->currentVisitorsCount() }} / {{ $pool->capacity }} · Plný</span>
                                @else
                                    <span class="badge-status-success">{{ $pool->currentVisitorsCount() }} / {{ $pool->capacity }} · Voľné</span>
                                @endif
                            </td>
                            <td>{{ $pool->water_temperature !== null ? $pool->water_temperature . ' °C' : '-' }}</td>
                            <td>
                                @if ($pool->is_active)
                                    <span class="badge-status-success">Aktívny</span>
                                @else
                                    <span class="badge-status-neutral">Neaktívny</span>
                                @endif
                            </td>
                            <td>
                                <button class="btn btn-outline-primary btn-sm px-3 fw-semibold"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#editPool{{ $pool->id }}">
                                    Upraviť
                                </button>
                            </td>
                        </tr>
                        <tr class="collapse" id="editPool{{ $pool->id }}">
                            <td colspan="6" class="bg-light p-3">
                                <form method="POST" action="{{ route('admin.pools.update', $pool) }}">
                                    @csrf
                                    @method('PATCH')
                                    <div class="row g-3 align-items-end">
                                        <div class="col-md-3">
                                            <label for="poolName{{ $pool->id }}" class="form-label fw-bold small">Názov *</label>
                                            <input type="text" name="name" id="poolName{{ $pool->id }}" class="form-control" value="{{ $pool->name }}" required>
                                        </div>
                                        <div class="col-md-2">
                                            <label for="poolType{{ $pool->id }}" class="form-label fw-bold small">Typ *</label>
                                            <select name="type" id="poolType{{ $pool->id }}" class="form-select" required>
                                                <option value="indoor" @selected($pool->type === 'indoor')>Krytý</option>
                                                <option value="outdoor" @selected($pool->type === 'outdoor')>Vonkajší</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label for="poolCap{{ $pool->id }}" class="form-label fw-bold small">Kapacita *</label>
                                            <input type="number" name="capacity" id="poolCap{{ $pool->id }}" class="form-control" min="{{ max(1, $pool->currentVisitorsCount()) }}" value="{{ $pool->capacity }}" required>
                                        </div>
                                        <div class="col-md-2">
                                            <label for="poolTemp{{ $pool->id }}" class="form-label fw-bold small">Teplota (°C)</label>
                                            <input type="number" step="0.1" name="water_temperature" id="poolTemp{{ $pool->id }}" class="form-control" value="{{ $pool->water_temperature }}">
                                        </div>
                                        <div class="col-md-2">
                                            <label for="poolActive{{ $pool->id }}" class="form-label fw-bold small">Stav *</label>
                                            <select name="is_active" id="poolActive{{ $pool->id }}" class="form-select">
                                                <option value="1" @selected($pool->is_active)>Aktívny</option>
                                                <option value="0" @selected(! $pool->is_active)>Neaktívny</option>
                                            </select>
                                        </div>
                                        <div class="col-md-12 d-flex gap-2">
                                            <button type="submit" class="btn btn-primary px-3 py-2 fw-semibold">Uložiť</button>
                                            <button type="button" class="btn btn-outline-secondary px-3 py-2 fw-semibold" data-bs-toggle="collapse" data-bs-target="#editPool{{ $pool->id }}">Zrušiť</button>
                                        </div>
                                    </div>
                                    <div class="form-text small mt-2">
                                        Aktuálne v bazéne: {{ $pool->currentVisitorsCount() }} (voľných miest: {{ $pool->freeSpots() }}). Kapacitu nemožno znížiť pod aktuálny počet návštevníkov.
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-3">Žiadne záznamy.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- opening hours and ticket types -->
    <div class="row g-4 my-2">
        <div class="col-12 col-lg-6">
            <div class="shadow-sm border rounded-3 py-4 px-4 bg-white h-100">
                <h4 class="fw-bold mb-1">Otváracie hodiny</h4>
                <p class="text-secondary small mb-3">Nastavenie otváracích hodín pre jednotlivé dni v týždni.</p>

                @foreach ($openingHours as $hour)
                    <form id="hourForm{{ $hour->id }}" method="POST" action="{{ route('admin.opening-hours.update', $hour) }}">
                        @csrf
                        @method('PATCH')
                    </form>
                @endforeach

                <div class="table-responsive border rounded-3 overflow-hidden">
                    <table class="table custom-table align-middle">
                        <thead>
                            <tr>
                                <th scope="col">Deň</th>
                                <th scope="col">Otvorené od</th>
                                <th scope="col">Otvorené do</th>
                                <th scope="col">Akcia</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $days = [1 => 'Pondelok', 2 => 'Utorok', 3 => 'Streda', 4 => 'Štvrtok', 5 => 'Piatok', 6 => 'Sobota', 7 => 'Nedeľa'];
                            @endphp
                            @forelse ($openingHours as $hour)
                                <tr>
                                    <td>{{ $days[$hour->day_of_week] ?? $hour->day_of_week }}</td>
                                    <td>
                                        <input type="time" name="open_from" form="hourForm{{ $hour->id }}" class="form-control" value="{{ substr($hour->open_from, 0, 5) }}" required>
                                    </td>
                                    <td>
                                        <input type="time" name="open_to" form="hourForm{{ $hour->id }}" class="form-control" value="{{ substr($hour->open_to, 0, 5) }}" required>
                                    </td>
                                    <td>
                                        <button type="submit" form="hourForm{{ $hour->id }}" class="btn btn-primary btn-sm px-3 fw-semibold">Uložiť</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-3">Otváracie hodiny nie sú zadané.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="shadow-sm border rounded-3 py-4 px-4 bg-white h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="fw-bold mb-1">Typy vstupov</h4>
                        <p class="text-secondary small m-0">Nastavenie cien, platnosti a dostupnosti typov vstupov.</p>
                    </div>
                    <button class="btn btn-outline-primary px-3 py-2 fw-semibold"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#addTicketType">
                        + Pridať typ vstupu
                    </button>
                </div>

                <div class="collapse mb-4" id="addTicketType">
                    <form method="POST" action="{{ route('admin.ticket-types.store') }}" class="border rounded-3 p-3 bg-light">
                        @csrf
                        <h6 class="fw-bold mb-3">Nový typ vstupu</h6>
                        <div class="row g-3">
                            <div class="col-12 col-sm-7">
                                <label for="newTicketName" class="form-label fw-bold small mb-1">Názov *</label>
                                <input type="text" name="name" id="newTicketName" class="form-control" value="{{ old('name') }}" required placeholder="napr. Celodenný dospelý">
                            </div>
                            <div class="col-12 col-sm-5">
                                <label for="newTicketKind" class="form-label fw-bold small mb-1">Kategória *</label>
                                <select name="type" id="newTicketKind" class="form-select" required>
                                    <option value="single" @selected(old('type') === 'single')>Jednorazový</option>
                                    <option value="timed" @selected(old('type') === 'timed')>Časový</option>
                                    <option value="pass" @selected(old('type') === 'pass')>Permanentka</option>
                                </select>
                            </div>
                            <div class="col-6 col-sm-3">
                                <label for="newTicketPrice" class="form-label fw-bold small mb-1">Cena (CZK) *</label>
                                <input type="number" step="0.01" min="0" name="price" id="newTicketPrice" class="form-control" value="{{ old('price') }}" required placeholder="0">
                            </div>
                            <div class="col-6 col-sm-3">
                                <label for="newTicketEntries" class="form-label fw-bold small mb-1">Vstupy</label>
                                <input type="number" min="1" name="total_entries" id="newTicketEntries" class="form-control" value="{{ old('total_entries') }}" placeholder="—">
                            </div>
                            <div class="col-6 col-sm-3">
                                <label for="newTicketMinutes" class="form-label fw-bold small mb-1">Minúty</label>
                                <input type="number" min="1" name="duration_minutes" id="newTicketMinutes" class="form-control" value="{{ old('duration_minutes') }}" placeholder="—">
                            </div>
                            <div class="col-6 col-sm-3">
                                <label for="newTicketDays" class="form-label fw-bold small mb-1">Dni</label>
                                <input type="number" min="1" name="validity_days" id="newTicketDays" class="form-control" value="{{ old('validity_days') }}" placeholder="—">
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="newTicketActive" class="form-label fw-bold small mb-1">Stav *</label>
                                <select name="is_active" id="newTicketActive" class="form-select">
                                    <option value="1" @selected(old('is_active', '1') === '1')>Aktívny</option>
                                    <option value="0" @selected(old('is_active') === '0')>Neaktívny</option>
                                </select>
                            </div>
                            <div class="col-12 d-flex gap-2 pt-2">
                                <button type="submit" class="btn btn-primary px-3 py-2 fw-semibold">Pridať</button>
                                <button type="button" class="btn btn-outline-secondary px-3 py-2 fw-semibold" data-bs-toggle="collapse" data-bs-target="#addTicketType">Zrušiť</button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="table-responsive border rounded-3 overflow-hidden">
                    <table class="table custom-table align-middle">
                        <thead>
                            <tr>
                                <th scope="col">Typ</th>
                                <th scope="col">Platnosť</th>
                                <th scope="col">Cena</th>
                                <th scope="col">Stav</th>
                                <th scope="col">Akcia</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($ticketTypes as $ticketType)
                                <tr>
                                    <td>{{ $ticketType->name }}</td>
                                    <td>{{ $ticketType->validityLabel() }}</td>
                                    <td>{{ $ticketType->price }} CZK</td>
                                    <td>
                                        @if ($ticketType->is_active)
                                            <span class="badge-status-success">Aktívny</span>
                                        @else
                                            <span class="badge-status-neutral">Neaktívny</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button class="btn btn-outline-primary btn-sm px-3 fw-semibold"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#editTicketType{{ $ticketType->id }}">
                                            Upraviť
                                        </button>
                                    </td>
                                </tr>
                                <tr class="collapse" id="editTicketType{{ $ticketType->id }}">
                                    <td colspan="5" class="bg-light p-3">
                                        <form method="POST" action="{{ route('admin.ticket-types.update', $ticketType) }}">
                                            @csrf
                                            @method('PATCH')
                                            <h6 class="fw-bold mb-3">Upraviť typ vstupu: {{ $ticketType->name }}</h6>
                                            <div class="row g-3">
                                                <div class="col-12 col-sm-7">
                                                    <label for="ticketName{{ $ticketType->id }}" class="form-label fw-bold small mb-1">Názov *</label>
                                                    <input type="text" name="name" id="ticketName{{ $ticketType->id }}" class="form-control" value="{{ $ticketType->name }}" required>
                                                </div>
                                                <div class="col-12 col-sm-5">
                                                    <label for="ticketKind{{ $ticketType->id }}" class="form-label fw-bold small mb-1">Kategória *</label>
                                                    <select name="type" id="ticketKind{{ $ticketType->id }}" class="form-select" required>
                                                        <option value="single" @selected($ticketType->type === 'single')>Jednorazový</option>
                                                        <option value="timed" @selected($ticketType->type === 'timed')>Časový</option>
                                                        <option value="pass" @selected($ticketType->type === 'pass')>Permanentka</option>
                                                    </select>
                                                </div>
                                                <div class="col-6 col-sm-3">
                                                    <label for="ticketPrice{{ $ticketType->id }}" class="form-label fw-bold small mb-1">Cena (CZK) *</label>
                                                    <input type="number" step="0.01" min="0" name="price" id="ticketPrice{{ $ticketType->id }}" class="form-control" value="{{ $ticketType->price }}" required>
                                                </div>
                                                <div class="col-6 col-sm-3">
                                                    <label for="ticketEntries{{ $ticketType->id }}" class="form-label fw-bold small mb-1">Vstupy</label>
                                                    <input type="number" min="1" name="total_entries" id="ticketEntries{{ $ticketType->id }}" class="form-control" value="{{ $ticketType->total_entries }}" placeholder="—">
                                                </div>
                                                <div class="col-6 col-sm-3">
                                                    <label for="ticketMinutes{{ $ticketType->id }}" class="form-label fw-bold small mb-1">Minúty</label>
                                                    <input type="number" min="1" name="duration_minutes" id="ticketMinutes{{ $ticketType->id }}" class="form-control" value="{{ $ticketType->duration_minutes }}" placeholder="—">
                                                </div>
                                                <div class="col-6 col-sm-3">
                                                    <label for="ticketDays{{ $ticketType->id }}" class="form-label fw-bold small mb-1">Dni</label>
                                                    <input type="number" min="1" name="validity_days" id="ticketDays{{ $ticketType->id }}" class="form-control" value="{{ $ticketType->validity_days }}" placeholder="—">
                                                </div>
                                                <div class="col-12 col-sm-6">
                                                    <label for="ticketActive{{ $ticketType->id }}" class="form-label fw-bold small mb-1">Stav *</label>
                                                    <select name="is_active" id="ticketActive{{ $ticketType->id }}" class="form-select">
                                                        <option value="1" @selected($ticketType->is_active)>Aktívny</option>
                                                        <option value="0" @selected(! $ticketType->is_active)>Neaktívny</option>
                                                    </select>
                                                </div>
                                                <div class="col-12 d-flex gap-2 pt-2">
                                                    <button type="submit" class="btn btn-primary px-3 py-2 fw-semibold">Uložiť</button>
                                                    <button type="button" class="btn btn-outline-secondary px-3 py-2 fw-semibold" data-bs-toggle="collapse" data-bs-target="#editTicketType{{ $ticketType->id }}">Zrušiť</button>
                                                </div>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-secondary py-3">Typy vstupov nie sú zadané.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- notice banner -->
    <div class="rounded-3 p-3 my-4 info-banner-soft">
        <p class="m-0">Používateľov ani bazény s históriou nemažte. Na ukončenie používania zmeňte stav na neaktívny.</p>
    </div>
@endsection