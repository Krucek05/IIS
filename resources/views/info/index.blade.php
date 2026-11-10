@extends('layouts.app')

@section('title', 'Informácie a Cenník - Mestský Bazén')

@section('content')
    <div class="mb-4">
        <h1 class="mb-1">Cenník a Otváracie hodiny</h1>
        <p class="text-secondary mb-0">Prehľad vstupného a otváracích hodín pre jednotlivé bazény.</p>
    </div>

    <!-- Ticket pricing -->
    <div class="mb-5">
        <h3 class="fw-bold mb-3">Cenník vstupného</h3>
        <div class="row g-3">
            @forelse ($ticketTypes as $type)
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body p-4 d-flex flex-column">
                            <h5 class="card-title fw-bold text-dark mb-1">{{ $type->name }}</h5>
                            <div class="fs-3 fw-bold text-primary mb-3">
                                {{ number_format((float)$type->price, 2) }} €
                            </div>
                            <ul class="list-unstyled text-secondary small mb-3 flex-grow-1">
                                @if ($type->duration_minutes)
                                    <li class="mb-1"><strong>Doba platnosti:</strong> {{ $type->duration_minutes }} minút</li>
                                @endif
                                @if ($type->total_entries)
                                    <li class="mb-1"><strong>Počet vstupov:</strong> {{ $type->total_entries }}</li>
                                @endif
                                @if ($type->validity_days)
                                    <li><strong>Platnosť:</strong> {{ $type->validity_days }} dní</li>
                                @endif
                            </ul>
                            @auth
                                @if (auth()->user()->role === 'customer')
                                    <form method="POST" action="{{ route('tickets.store') }}" class="mt-auto">
                                        @csrf
                                        <input type="hidden" name="ticket_type_id" value="{{ $type->id }}">
                                        <button type="submit" class="btn btn-outline-primary w-100">Kúpiť lístok</button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">Cenník sa pripravuje.</div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Opening Hours -->
    <div>
        <h3 class="fw-bold mb-3">Otváracie hodiny</h3>
        @php
            $days = [
                1 => 'Pondelok',
                2 => 'Utorok',
                3 => 'Streda',
                4 => 'Štvrtok',
                5 => 'Piatok',
                6 => 'Sobota',
                7 => 'Nedeľa',
            ];
        @endphp
        <div class="row g-4">
            @forelse ($pools as $pool)
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold mb-3">{{ $pool->name }}</h5>
                            @if ($pool->openingHours->isNotEmpty())
                                <table class="table table-sm table-borderless mb-0">
                                    <tbody>
                                        @foreach ($pool->openingHours as $hour)
                                            <tr>
                                                <td class="fw-semibold text-secondary" style="width: 40%;">
                                                    {{ $days[$hour->day_of_week] ?? ('Deň ' . $hour->day_of_week) }}
                                                </td>
                                                <td>
                                                    {{ substr($hour->open_from, 0, 5) }} – {{ substr($hour->open_to, 0, 5) }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <p class="text-secondary small mb-0">Otváracie hodiny nie sú špecifikované.</p>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">Žiadne bazény.</div>
                </div>
            @endforelse
        </div>
    </div>
@endsection
