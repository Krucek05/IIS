@extends('layouts.app')

@section('title', 'Denný prehľad - Mestský Bazén')

@section('content')
    <h1 class="fw-bold mb-1">Denný prehľad</h1>
    <p class="text-secondary mb-4">{{ $currentDateTime }} · Evidencia návštev a prevádzky bazénov.</p>

    @if ($errors->any())
        <div class="alert alert-danger mb-4" role="alert">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- pool cards -->
    <div id="poolsList" class="d-flex flex-nowrap overflow-x-auto py-2 my-2">
        @forelse ($pools as $pool)
            <div class="shadow-sm border rounded-3 py-4 px-4 bg-white my-2 me-4">
                <h4>{{ $pool->name }}</h4>
                <p>{{ $pool->type === 'indoor' ? 'Krytý' : 'Vonkajší' }} · {{ number_format($pool->water_temperature ?? 27.0, 1) }} °C</p>
                <div class="d-flex align-items-center">
                    <h1 class="my-0 py-0 me-3">{{ $pool->currentVisitorsCount() }} / {{ $pool->capacity }}</h1>
                    <p class="my-0 py-0 text-secondary">návštevníkov</p>
                </div>
                @if ($pool->isFull())
                    <span class="badge-status-danger mt-3">Plný · vstup pozastavený</span>
                @else
                    <span class="badge-status-success mt-3">Voľné · {{ $pool->freeSpots() }} miest</span>
                @endif
            </div>
        @empty
            <p class="text-secondary m-0">Momentálne nie sú k dispozícii žiadne aktívne bazény.</p>
        @endforelse
    </div>

    <!-- arrival and departure row -->
    <div class="row g-4 my-2">
        <!-- record arrival -->
        <div class="col-12 col-lg-6">
            <div class="shadow-sm border rounded-3 py-4 px-4 bg-white h-100 d-flex flex-column justify-content-between">
                <div>
                    <h4 class="fw-bold mb-1">Zaznamenať príchod</h4>
                    <p class="text-secondary small mb-3">Vyberte zákazníka, platný vstup a cieľový bazén.</p>
                    <p class="text-secondary small mb-3">Polia označené * sú povinné. Ostatné polia sú voliteľné.</p>

                    <form id="checkInForm" method="POST" action="{{ route('instructor.visits.checkin') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold small mb-1" for="arrivalTicket">Zákazník a platný vstup *</label>
                            <select id="arrivalTicket" name="ticket_id" class="form-select" required>
                                @forelse ($validTickets as $ticket)
                                    <option value="{{ $ticket->id }}">
                                        {{ $ticket->user?->first_name }} {{ $ticket->user?->last_name }} ({{ $ticket->user?->email }}) · {{ $ticket->ticketType?->name }} (zostáva {{ $ticket->remaining_entries ?? 1 }} vstupov)
                                    </option>
                                @empty
                                    <option value="">Žiadne platné vstupenky na použitie</option>
                                @endforelse
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small mb-1" for="arrivalPool">Cieľový bazén *</label>
                            <select id="arrivalPool" name="pool_id" class="form-select" required onchange="checkPoolCapacity(this)">
                                @foreach ($pools as $pool)
                                    <option value="{{ $pool->id }}"
                                        data-full="{{ $pool->isFull() ? '1' : '0' }}"
                                        data-free="{{ $pool->freeSpots() }}"
                                        data-cap="{{ $pool->capacity }}"
                                        data-cur="{{ $pool->currentVisitorsCount() }}"
                                        data-name="{{ $pool->name }}"
                                        @selected($loop->first)>
                                        {{ $pool->name }} · {{ $pool->currentVisitorsCount() }} / {{ $pool->capacity }} (voľné: {{ $pool->freeSpots() }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- full pool alert -->
                        <div id="poolFullAlert" class="alert alert-danger py-2 px-3 small mb-3 border-danger border-opacity-25 d-none" role="alert" style="background-color: #fce8e6; color: #c5221f;">
                            <span id="poolFullAlertText">Bazén je plný. Príchod nemožno uložiť. Vyberte iný bazén alebo počkajte na uvoľnenie miesta.</span>
                        </div>
                    </form>
                </div>

                <div class="d-flex align-items-center gap-3 pt-2">
                    <button type="submit" form="checkInForm" id="checkInBtn" class="btn btn-primary px-3 py-2 fw-semibold" @disabled($validTickets->isEmpty() || $pools->isEmpty())>Zaznamenať príchod</button>
                    <span class="text-secondary small">Čas príchodu: {{ now()->format('d. m. Y · H:i') }}</span>
                </div>
            </div>
        </div>

        <!-- record departure -->
        <div class="col-12 col-lg-6">
            <div class="shadow-sm border rounded-3 py-4 px-4 bg-white h-100 d-flex flex-column justify-content-between">
                <div>
                    <h4 class="fw-bold mb-1">Zaznamenať odchod</h4>
                    <p class="text-secondary small mb-4">Vyberte prebiehajúcu návštevu. Odchod uvoľní miesto v bazéne.</p>

                    @if ($activeVisits->isNotEmpty())
                        <div class="mb-3">
                            <label class="form-label fw-bold small mb-1" for="departureVisitSelect">Zákazník / aktívna návšteva *</label>
                            <select id="departureVisitSelect" class="form-select" onchange="updateDepartureDetails(this)">
                                @foreach ($activeVisits as $visit)
                                    <option value="{{ $visit->id }}"
                                        data-ticket="{{ $visit->ticket?->ticketType?->name ?? 'Jednorazový' }}"
                                        data-entered="{{ substr((string) $visit->entered_at, 0, 5) }}"
                                        data-action="{{ route('instructor.visits.checkout', $visit) }}">
                                        {{ $visit->ticket?->user?->first_name }} {{ $visit->ticket?->user?->last_name }} · {{ $visit->pool?->name }} · príchod {{ substr((string) $visit->entered_at, 0, 5) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="table-responsive border rounded-3 overflow-hidden mb-3">
                            <table class="table custom-table align-middle">
                                <thead>
                                    <tr>
                                        <th scope="col">Použitý vstup</th>
                                        <th scope="col">Príchod</th>
                                        <th scope="col">Stav</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td id="depTableTicket">{{ $activeVisits->first()->ticket?->ticketType?->name ?? 'Jednorazový' }}</td>
                                        <td id="depTableEntered">{{ substr((string) $activeVisits->first()->entered_at, 0, 5) }}</td>
                                        <td><span class="badge-status-info">Prebiehajúca</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <p class="text-secondary small mb-3">Čas odchodu: {{ now()->format('d. m. Y · H:i') }}. Návšteva bude označená ako ukončená.</p>
                    @else
                        <div class="table-responsive border rounded-3 overflow-hidden mb-3">
                            <table class="table custom-table align-middle">
                                <thead>
                                    <tr>
                                        <th scope="col">Použitý vstup</th>
                                        <th scope="col">Príchod</th>
                                        <th scope="col">Stav</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="3" class="text-center text-secondary py-3">Momentálne v bazénoch nie sú žiadni aktívni návštevníci.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                <div class="pt-2">
                    @if ($activeVisits->isNotEmpty())
                        <form id="checkOutForm" method="POST" action="{{ route('instructor.visits.checkout', $activeVisits->first()) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-primary px-3 py-2 fw-semibold">Zaznamenať odchod</button>
                        </form>
                    @else
                        <button type="button" class="btn btn-disabled-soft text-secondary px-3 py-2 fw-semibold" disabled>Zaznamenať odchod</button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- upcoming lessons today -->
    <div class="shadow-sm border rounded-3 py-4 px-4 bg-white my-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">Najbližšie lekcie dnes</h4>
            <a href="{{ route('instructor.attendance.index') }}" class="btn btn-outline-primary px-3 py-2 fw-semibold">Otvoriť dochádzku</a>
        </div>

        <div class="table-responsive border rounded-3 overflow-hidden">
            <table class="table custom-table align-middle">
                <thead>
                    <tr>
                        <th scope="col">Čas</th>
                        <th scope="col">Kurz</th>
                        <th scope="col">Inštruktor</th>
                        <th scope="col">Bazén</th>
                        <th scope="col">Prihlásení</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($todayLessons as $lesson)
                        <tr>
                            <td>{{ $lesson->dateLabel() }}</td>
                            <td class="fw-semibold">{{ $lesson->course?->name ?? 'Kurz' }}</td>
                            <td>{{ $lesson->course?->instructor ? $lesson->course->instructor->first_name . ' ' . $lesson->course->instructor->last_name : 'Inštruktor' }}</td>
                            <td>{{ $lesson->pool?->name ?? 'Plavecký bazén' }}</td>
                            <td>{{ $lesson->course?->enrolledCount() ?? 0 }} / {{ $lesson->course?->capacity ?? 12 }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-3">Dnes nie sú naplánované žiadne ďalšie lekcie.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- report incident -->
    <div class="shadow-sm border rounded-3 py-4 px-4 bg-white my-4">
        <h4 class="fw-bold mb-1">Nahlásiť incident</h4>
        <p class="text-secondary small mb-1">Záznam udalosti pre internú evidenciu. Lekciu vyberte len vtedy, ak s ňou incident súvisí.</p>
        <p class="text-secondary small mb-4">Polia označené * sú povinné. Ostatné polia sú voliteľné.</p>

        <form method="POST" action="{{ route('instructor.incidents.store') }}">
            @csrf
            <div class="row g-3 mb-3">
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold small mb-1" for="incidentPool">Bazén *</label>
                    <select id="incidentPool" name="pool_id" class="form-select" required>
                        @foreach ($pools as $pool)
                            <option value="{{ $pool->id }}">{{ $pool->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold small mb-1" for="incidentLesson">Lekcia (voliteľné)</label>
                    <select id="incidentLesson" name="lesson_id" class="form-select">
                        <option value="">Bez súvisiacej lekcie</option>
                        @foreach ($todayLessons as $lesson)
                            <option value="{{ $lesson->id }}">{{ $lesson->dateLabel() }} · {{ $lesson->course?->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold small mb-1" for="incidentType">Typ incidentu *</label>
                    <select id="incidentType" name="type" class="form-select" required>
                        <option value="injury">Drobný úraz</option>
                        <option value="technical">Technická porucha</option>
                        <option value="overcapacity">Prekročenie kapacity</option>
                        <option value="other">Iná udalosť</option>
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold small mb-1" for="incidentTime">Dátum a čas *</label>
                    <input type="text" id="incidentTime" name="happened_at" class="form-control" value="{{ now()->format('d. m. Y H:i') }}" required>
                    <div class="form-text text-secondary small">DD. MM. RRRR HH:MM · Predvolene teraz.</div>
                </div>
                <div class="col-12 col-md-8">
                    <label class="form-label fw-bold small mb-1" for="incidentDesc">Popis *</label>
                    <textarea id="incidentDesc" name="description" class="form-control" rows="2" placeholder="Stručne popíšte, čo sa stalo..." required></textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-primary px-3 py-2 fw-semibold">Uložiť incident</button>
        </form>

        <hr class="my-4">
        <h5 class="fw-bold mb-3">Posledné zaznamenané incidenty</h5>
        <div class="table-responsive border rounded-3 overflow-hidden">
            <table class="table custom-table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Dátum a čas</th>
                        <th scope="col">Bazén</th>
                        <th scope="col">Lekcia / Kurz</th>
                        <th scope="col">Typ</th>
                        <th scope="col">Popis</th>
                        <th scope="col">Zaznamenal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentIncidents ?? [] as $incident)
                        <tr>
                            <td>{{ $incident->happened_at }}</td>
                            <td>{{ $incident->pool?->name ?? '—' }}</td>
                            <td>
                                @if ($incident->lesson)
                                    {{ $incident->lesson->course?->name }} ({{ $incident->lesson->dateLabel() }})
                                @else
                                    <span class="text-secondary">Bez lekcie</span>
                                @endif
                            </td>
                            <td>
                                {{ match ($incident->type) {
                                    'injury' => 'Drobný úraz',
                                    'technical' => 'Technická porucha',
                                    'overcapacity' => 'Prekročenie kapacity',
                                    'other' => 'Iná udalosť',
                                    default => $incident->type,
                                } }}
                            </td>
                            <td>{{ $incident->description }}</td>
                            <td>{{ $incident->recordedBy ? $incident->recordedBy->first_name . ' ' . $incident->recordedBy->last_name : '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-3">Zatiaľ nie sú zaznamenané žiadne incidenty.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function checkPoolCapacity(select) {
        const opt = select.options[select.selectedIndex];
        if (!opt) return;

        const isFull = opt.getAttribute('data-full') === '1';
        const poolName = opt.getAttribute('data-name');
        const cur = opt.getAttribute('data-cur');
        const cap = opt.getAttribute('data-cap');
        const alertBox = document.getElementById('poolFullAlert');
        const alertText = document.getElementById('poolFullAlertText');
        const checkInBtn = document.getElementById('checkInBtn');

        if (isFull) {
            alertText.textContent = `${poolName} je plný (${cur} / ${cap}). Príchod nemožno uložiť. Vyberte iný bazén alebo počkajte na uvoľnenie miesta.`;
            alertBox.classList.remove('d-none');
            if (checkInBtn) {
                checkInBtn.disabled = true;
                checkInBtn.className = 'btn btn-disabled-soft text-secondary px-3 py-2 fw-semibold';
            }
        } else {
            alertBox.classList.add('d-none');
            if (checkInBtn) {
                checkInBtn.disabled = false;
                checkInBtn.className = 'btn btn-primary px-3 py-2 fw-semibold';
            }
        }
    }

    function updateDepartureDetails(select) {
        const opt = select.options[select.selectedIndex];
        if (!opt) return;

        const ticket = opt.getAttribute('data-ticket');
        const entered = opt.getAttribute('data-entered');
        const action = opt.getAttribute('data-action');

        const tableTicket = document.getElementById('depTableTicket');
        const tableEntered = document.getElementById('depTableEntered');
        const checkOutForm = document.getElementById('checkOutForm');

        if (tableTicket) tableTicket.textContent = ticket;
        if (tableEntered) tableEntered.textContent = entered;
        if (checkOutForm) checkOutForm.action = action;
    }

    document.addEventListener('DOMContentLoaded', function () {
        const arrivalPool = document.getElementById('arrivalPool');
        if (arrivalPool) {
            checkPoolCapacity(arrivalPool);
        }
    });
</script>
@endpush
