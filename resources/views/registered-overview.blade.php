@extends('layouts.app')

@section('title', 'Moje vstupy - Mestský Bazén')

@section('content')
    <!-- registered overview -->
    <div>
        <h2 class="fw-bolder">Moje vstupy</h2>
        <p class="text-secondary">Vaše platné vstupy, permanentky a história návštev na jednom mieste.</p>

        <!-- active pass -->
        @forelse ($activeTickets as $ticket)
            <div id="activeEntryPass" class="shadow-sm border rounded-3 py-4 px-4 bg-white my-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold m-0">Aktívna permanentka</h3>
                    <span class="badge-status-success" id="active">Platná</span>
                </div>
                <div class="row g-4 align-items-center">
                    <div class="col-md-5">
                        <h5 class="fw-bold">{{ $ticket->ticketType->name ?? 'Permanentka' }}</h5>
                        <p class="m-0 text-secondary small">Zakúpená {{ $ticket->created_at ? $ticket->created_at->format('d. m. Y') : '-' }} · Jeden vstup na návštevu</p>
                    </div>
                    <div class="col-md-3 text-md-start">
                        <h2 class="fw-bold text-primary m-0">{{ $ticket->remaining_entries }} z {{ $ticket->ticketType->total_entries ?? $ticket->remaining_entries }} vstupov</h2>
                        <p class="m-0 text-secondary small">Zostáva na využitie</p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <h5 class="fw-bold">Platná do {{ $ticket->valid_until ? $ticket->valid_until->format('d. m. Y') : 'Neobmedzene' }}</h5>
                        <p class="m-0 text-secondary small">{{ $ticket->ticketType->validity_days ? 'Platnosť ' . $ticket->ticketType->validity_days . ' dní od nákupu' : 'Platnosť podľa typu vstupu' }}</p>
                    </div>
                </div>
            </div>
        @empty
            <div class="shadow-sm border rounded-3 py-4 px-4 bg-white my-4">
                <h4 class="fw-bold mb-1">Žiadna aktívna permanentka</h4>
                <p class="text-secondary small m-0">Momentálne nemáte žiadnu platnú permanentku Môžete si ju zakúpiť nižšie</p>
            </div>
        @endforelse

        <!-- buy ticket and order summary -->
        <form method="POST" action="{{ route('tickets.store') }}">
            @csrf
            <div class="d-flex flex-column flex-lg-row gap-4 my-4 align-items-stretch">
                <!-- buy ticket -->
                <div class="border shadow-sm rounded-3 py-4 px-4 bg-white flex-grow-1">
                    <h3 class="fw-bold">Kúpiť vstup</h3>
                    <p class="text-secondary small">Zvoľte typ vstupu a deň použitia. Permanentka platí od dátumu nákupu.</p>
                    
                    <div id="entryOptions" class="d-flex flex-nowrap overflow-x-auto gap-3 my-2 pb-3 pt-2">
                        @foreach ($ticketTypes as $index => $type)
                            <div style="flex: 0 0 220px;">
                                <input type="radio" class="btn-check ticket-radio" name="ticket_type_id" id="ticket_{{ $type->id }}" value="{{ $type->id }}" data-name="{{ $type->name }}" data-price="{{ (int)$type->price }}" {{ $index === 0 ? 'checked' : '' }} required>
                                <label class="card h-100 p-3 shadow-sm" for="ticket_{{ $type->id }}" style="cursor: pointer;">
                                    <h5 class="fw-bold">{{ $type->name }}</h5>
                                    <p class="my-1 text-secondary small">
                                        @if ($type->type === 'pass')
                                            {{ $type->total_entries }} vstupov · {{ $type->validity_days }} dní
                                        @elseif ($type->duration_minutes)
                                            {{ $type->duration_minutes }} minút
                                        @else
                                            Jeden vstup
                                        @endif
                                    </p>
                                    <h3 class="fw-bold mt-auto text-primary">{{ number_format($type->price, 0, '', ' ') }} CZK</h3>
                                </label>
                            </div>
                        @endforeach
                    </div>

                    <h6 class="mb-2 fw-bold small">Dátum použitia *</h6>
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <input type="date" name="valid_from" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-6">
                            <p class="my-1 text-secondary small">Vstup do bazéna závisí od aktuálnej kapacity pri príchode.</p>
                        </div>
                    </div>
                    <div class="form-text small">DD. MM. RRRR · Predvolene dnešný dátum.</div>

                </div>

                <!-- order summary -->
                <div id="orderSummary" class="shadow-sm d-flex flex-column justify-content-between border rounded-3 py-4 px-4 bg-white">
                    <div>
                        <h3 class="fw-bold mb-3">Súhrn nákupu</h3>
                        <h6 id="summaryTicketName" class="fw-bold">{{ $ticketTypes->first()->name ?? 'Jednorazový' }}</h6>
                        <p class="small text-secondary">1 osoba · {{ date('d. m. Y') }}. Platnosť od zaznamenaného príchodu.</p>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="my-auto text-secondary">Celkom</h6>
                            <h3 id="summaryTicketPrice" class="fw-bold m-0 text-primary">{{ $ticketTypes->first() ? number_format($ticketTypes->first()->price, 0, '', ' ') . ' CZK' : '0 CZK' }}</h3>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 mb-2" @disabled($ticketTypes->isEmpty())>Potvrdiť nákup</button>
                        <p class="small text-secondary m-0">Po potvrdení sa vstup uloží do vášho účtu. Pri príchode ho overí recepcia.</p>
                    </div>
                </div>
            </div>
        </form>

        <!-- visit history -->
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
                        @forelse ($visits as $visit)
                            <tr>
                                <td>{{ $visit->entered_at ? \Carbon\Carbon::parse($visit->entered_at)->format('d. m. Y') : ($visit->created_at ? $visit->created_at->format('d. m. Y') : '-') }}</td>
                                <td>{{ $visit->pool->name ?? 'Plavecký bazén' }}</td>
                                <td>{{ $visit->ticket->ticketType->name ?? 'Vstup' }}</td>
                                <td>{{ $visit->entered_at ? \Carbon\Carbon::parse($visit->entered_at)->format('H:i') : '-' }}</td>
                                <td>{{ $visit->exited_at ? \Carbon\Carbon::parse($visit->exited_at)->format('H:i') : '-' }}</td>
                                <td>
                                    @if ($visit->exited_at)
                                        <span class="badge-status-neutral">Ukončená</span>
                                    @else
                                        <span class="badge-status-success">Prebieha</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-secondary py-4">Zatiaľ nemáte žiadne zaznamenané návštevy.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- my course enrollments -->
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
                        @forelse ($enrollments as $enrollment)
                            @php
                                $nextLesson = $enrollment->course->lessons?->first(fn($l) => \Carbon\Carbon::parse($l->starts_at)->isFuture());
                            @endphp
                            <tr>
                                <td>{{ $enrollment->course->name }}</td>
                                <td>
                                    @if ($nextLesson)
                                        {{ \Carbon\Carbon::parse($nextLesson->starts_at)->format('d. m. Y · H:i') }} – {{ \Carbon\Carbon::parse($nextLesson->ends_at)->format('H:i') }}
                                    @elseif ($enrollment->course->status === 'completed')
                                        Kurz ukončený
                                    @else
                                        Podľa rozvrhu
                                    @endif
                                </td>
                                <td>{{ $enrollment->enrolled_at ? $enrollment->enrolled_at->format('d. m. Y') : ($enrollment->created_at ? $enrollment->created_at->format('d. m. Y') : '-') }}</td>
                                <td>
                                    @if ($enrollment->status === 'enrolled')
                                        <span class="badge-status-success">Prihlásená</span>
                                    @elseif ($enrollment->status === 'cancelled')
                                        <span class="badge-status-danger">Zrušená</span>
                                    @else
                                        <span class="badge-status-neutral">{{ ucfirst($enrollment->status) }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-secondary py-4">Zatiaľ nie ste prihlásení na žiadne kurzy.</td>
                            </tr>
                        @endforelse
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
