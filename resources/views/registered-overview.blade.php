@extends('layouts.app')

@section('title', 'Moje vstupy - Mestský Bazén')

@section('content')
    <!-- registered overview -->
    <div>
        <h2 class="fw-bolder">Moje vstupy</h2>
        <p class="text-secondary">Vaše platné vstupy, permanentky a história návštev na jednom mieste.</p>

        <!-- Aktívna permanentka -->
        <div id="activeEntryPass" class="shadow-sm border rounded-3 py-4 px-4 bg-white my-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold m-0">Aktívna permanentka</h3>
                <span class="badge-status-success" id="active">Platná</span>
            </div>
            <div class="row g-4 align-items-center">
                <div class="col-md-4">
                    <h5 class="fw-bold">Permanentka · 10 vstupov</h5>
                    <p class="m-0 text-secondary small">Zakúpená 01. 10. 2026 · Jeden vstup na návštevu</p>
                </div>
                <div class="col-md-4 text-md-center">
                    <h2 class="fw-bold text-primary m-0">7 z 10 vstupov</h2>
                    <p class="m-0 text-secondary small">Zostáva na využitie</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <h5 class="fw-bold">Platná do 29. 12. 2026</h5>
                    <p class="m-0 text-secondary small">Platnosť 90 dní od nákupu</p>
                </div>
            </div>
        </div>

        <!-- Kúpiť vstup & Súhrn nákupu -->
        <form method="POST" action="{{ route('tickets.store') }}">
            @csrf
            <div class="d-flex flex-column flex-lg-row gap-4 my-4 align-items-stretch">
                <!-- Kúpiť vstup -->
                <div class="border shadow-sm rounded-3 py-4 px-4 bg-white flex-grow-1">
                    <h3 class="fw-bold">Kúpiť vstup</h3>
                    <p class="text-secondary small">Zvoľte typ vstupu a deň použitia. Permanentka platí od dátumu nákupu.</p>
                    
                    <div id="entryOptions" class="d-flex flex-nowrap overflow-x-auto gap-3 my-2 pb-3 pt-2">
                        @if (isset($ticketTypes) && count($ticketTypes) > 0)
                            @foreach ($ticketTypes as $index => $type)
                                <div style="flex: 0 0 220px;">
                                    <input type="radio" class="btn-check ticket-radio" name="ticket_type_id" id="ticket_{{ $type->id }}" value="{{ $type->id }}" data-name="{{ $type->name }}" data-price="{{ $type->price }}" {{ $index === 0 ? 'checked' : '' }}>
                                    <label class="card h-100 p-3 shadow-sm" for="ticket_{{ $type->id }}" style="cursor: pointer;">
                                        <h5 class="fw-bold">{{ $type->name }}</h5>
                                        <p class="my-1 text-secondary small">{{ $type->validity ?? $type->description ?? 'Jeden vstup' }}</p>
                                        <h3 class="fw-bold mt-auto text-primary">{{ $type->price }} CZK</h3>
                                    </label>
                                </div>
                            @endforeach
                        @else
                            {{-- Predvolené vzorové karty ak nie je databáza naplnená --}}
                            <div style="flex: 0 0 220px;">
                                <input type="radio" class="btn-check ticket-radio" name="ticket_type_id" id="ticket_1" value="1" data-name="Jednorazový" data-price="120" checked>
                                <label class="card h-100 p-3 shadow-sm" for="ticket_1" style="cursor: pointer;">
                                    <h5 class="fw-bold">Jednorazový</h5>
                                    <p class="my-1 text-secondary small">Jeden vstup v daný deň</p>
                                    <h3 class="fw-bold mt-auto text-primary">120 CZK</h3>
                                </label>
                            </div>
                            <div style="flex: 0 0 220px;">
                                <input type="radio" class="btn-check ticket-radio" name="ticket_type_id" id="ticket_2" value="2" data-name="90 minút" data-price="100">
                                <label class="card h-100 p-3 shadow-sm" for="ticket_2" style="cursor: pointer;">
                                    <h5 class="fw-bold">90 minút</h5>
                                    <p class="my-1 text-secondary small">Čas sa počíta od príchodu</p>
                                    <h3 class="fw-bold mt-auto text-primary">100 CZK</h3>
                                </label>
                            </div>
                            <div style="flex: 0 0 220px;">
                                <input type="radio" class="btn-check ticket-radio" name="ticket_type_id" id="ticket_3" value="3" data-name="Celodenný" data-price="180">
                                <label class="card h-100 p-3 shadow-sm" for="ticket_3" style="cursor: pointer;">
                                    <h5 class="fw-bold">Celodenný</h5>
                                    <p class="my-1 text-secondary small">Vstupy počas jedného dňa</p>
                                    <h3 class="fw-bold mt-auto text-primary">180 CZK</h3>
                                </label>
                            </div>
                            <div style="flex: 0 0 220px;">
                                <input type="radio" class="btn-check ticket-radio" name="ticket_type_id" id="ticket_4" value="4" data-name="Permanentka" data-price="950">
                                <label class="card h-100 p-3 shadow-sm" for="ticket_4" style="cursor: pointer;">
                                    <h5 class="fw-bold">Permanentka</h5>
                                    <p class="my-1 text-secondary small">10 vstupov · 90 dní</p>
                                    <h3 class="fw-bold mt-auto text-primary">950 CZK</h3>
                                </label>
                            </div>
                        @endif
                    </div>

                    <h6 class="mb-2 fw-bold small">Dátum použitia *</h6>
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <input type="date" name="valid_from" class="form-control" value="{{ date('Y-m-d') }}">
                            <div class="form-text small">DD. MM. RRRR · Predvolene dnešný dátum.</div>
                        </div>
                        <div class="col-md-6">
                            <p class="my-1 text-secondary small">Vstup do bazéna závisí od aktuálnej kapacity pri príchode.</p>
                        </div>
                    </div>
                </div>

                <!-- Súhrn nákupu -->
                <div id="orderSummary" class="shadow-sm d-flex flex-column justify-content-between border rounded-3 py-4 px-4 bg-white">
                    <div>
                        <h3 class="fw-bold mb-3">Súhrn nákupu</h3>
                        <h6 id="summaryTicketName" class="fw-bold">Jednorazový</h6>
                        <p class="small text-secondary">1 osoba · {{ date('d. m. Y') }}. Platnosť od zaznamenaného príchodu.</p>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="my-auto text-secondary">Celkom</h6>
                            <h3 id="summaryTicketPrice" class="fw-bold m-0 text-primary">120 CZK</h3>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 mb-2">Potvrdiť nákup</button>
                        <p class="small text-secondary m-0">Po potvrdení sa vstup uloží do vášho účtu. Pri príchode ho overí recepcia.</p>
                    </div>
                </div>
            </div>
        </form>

        <!-- História návštev -->
        <div class="shadow-sm border rounded-3 p-4 bg-white my-4">
            <h4 class="fw-bold mb-1">História návštev</h4>
            <p class="text-secondary small mb-3">Zobrazené sú posledné návštevy bazéna.</p>
            <div class="table-responsive border rounded-3 overflow-hidden">
                <table class="table custom-table align-middle">
                    <thead>
                        <tr>
                            <th scope="col">Dátum</th>
                            <th scope="col">Bazén</th>
                            <th scope="col">Vstup</th>
                            <th scope="col">Príchod</th>
                            <th scope="col">Odchod</th>
                            <th scope="col">Stav</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (isset($visits) && count($visits) > 0)
                            @foreach ($visits as $visit)
                                <tr>
                                    <td>{{ $visit->created_at ? $visit->created_at->format('d. m. Y') : '-' }}</td>
                                    <td>{{ $visit->pool->name ?? 'Plavecký bazén' }}</td>
                                    <td>{{ $visit->ticket->ticketType->name ?? 'Permanentka' }}</td>
                                    <td>{{ $visit->entered_at ? substr($visit->entered_at, 11, 5) : '-' }}</td>
                                    <td>{{ $visit->exited_at ? substr($visit->exited_at, 11, 5) : '-' }}</td>
                                    <td><span class="badge-status-neutral">{{ $visit->exited_at ? 'Ukončená' : 'Prebieha' }}</span></td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td>06. 10. 2026</td>
                                <td>Plavecký bazén</td>
                                <td>Permanentka</td>
                                <td>17:15</td>
                                <td>18:40</td>
                                <td><span class="badge-status-neutral">Ukončená</span></td>
                            </tr>
                            <tr>
                                <td>04. 10. 2026</td>
                                <td>Plavecký bazén</td>
                                <td>Permanentka</td>
                                <td>09:10</td>
                                <td>10:30</td>
                                <td><span class="badge-status-neutral">Ukončená</span></td>
                            </tr>
                            <tr>
                                <td>02. 10. 2026</td>
                                <td>Vonkajší bazén</td>
                                <td>Permanentka</td>
                                <td>15:00</td>
                                <td>16:20</td>
                                <td><span class="badge-status-neutral">Ukončená</span></td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Moje prihlásenia do kurzov -->
        <div class="shadow-sm border rounded-3 p-4 bg-white my-4">
            <h4 class="fw-bold mb-3">Moje prihlásenia do kurzov</h4>
            <div class="table-responsive border rounded-3 overflow-hidden">
                <table class="table custom-table align-middle">
                    <thead>
                        <tr>
                            <th scope="col">Kurz</th>
                            <th scope="col">Najbližšia lekcia</th>
                            <th scope="col">Registrácia</th>
                            <th scope="col">Stav</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (isset($enrollments) && count($enrollments) > 0)
                            @foreach ($enrollments as $enrollment)
                                <tr>
                                    <td>{{ $enrollment->course->name }}</td>
                                    <td>{{ $enrollment->course->next_lesson ?? 'Podľa rozvrhu' }}</td>
                                    <td>{{ $enrollment->created_at ? $enrollment->created_at->format('d. m. Y') : '-' }}</td>
                                    <td><span class="badge-status-success">Prihlásená</span></td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td>Aqua fitness</td>
                                <td>08. 10. 2026 · 18:00 – 19:00</td>
                                <td>28. 09. 2026</td>
                                <td><span class="badge-status-success">Prihlásená</span></td>
                            </tr>
                            <tr>
                                <td>Plávanie pre dospelých – leto</td>
                                <td>Kurz ukončený</td>
                                <td>15. 06. 2026</td>
                                <td><span class="badge-status-neutral">Ukončený</span></td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const radios = document.querySelectorAll('.ticket-radio');
        const summaryName = document.getElementById('summaryTicketName');
        const summaryPrice = document.getElementById('summaryTicketPrice');

        radios.forEach(radio => {
            radio.addEventListener('change', function () {
                if (this.checked) {
                    if (summaryName && this.dataset.name) {
                        summaryName.textContent = this.dataset.name;
                    }
                    if (summaryPrice && this.dataset.price) {
                        summaryPrice.textContent = this.dataset.price + ' CZK';
                    }
                }
            });
        });
    });
</script>
@endpush
