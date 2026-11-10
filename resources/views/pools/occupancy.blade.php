@extends('layouts.app')

@section('title', 'Obsadenosť bazénov - Mestský Bazén')

@section('content')
    <div class="mb-4">
        <h1 class="mb-1">Aktuálna obsadenosť bazénov</h1>
        <p class="text-secondary mb-0">Prehľad aktuálneho počtu návštevníkov v jednotlivých bazénoch.</p>
    </div>

    <div class="row g-4">
        @forelse ($pools as $pool)
            @php
                $occupancy = $pool->capacity > 0 ? round(($pool->active_visits_count / $pool->capacity) * 100) : 0;
                $color = $occupancy < 60 ? 'bg-success' : ($occupancy < 85 ? 'bg-warning text-dark' : 'bg-danger');
            @endphp
            <div class="col-md-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h4 class="card-title fw-bold mb-0">{{ $pool->name }}</h4>
                            <span class="badge {{ $color }} fs-6">{{ $occupancy }}%</span>
                        </div>

                        <p class="text-secondary small mb-3">
                            Kapacita: <strong>{{ $pool->capacity }}</strong> osôb |
                            Aktuálne prítomných: <strong>{{ $pool->active_visits_count }}</strong>
                        </p>

                        <div class="progress mb-3" style="height: 14px;">
                            <div class="progress-bar {{ $color }}"
                                 role="progressbar"
                                 style="width: {{ min(100, $occupancy) }}%;"
                                 aria-valuenow="{{ $occupancy }}"
                                 aria-valuemin="0"
                                 aria-valuemax="100">
                            </div>
                        </div>

                        <div class="d-flex justify-content-between text-secondary small">
                            <span>Voľné miesta: <strong class="text-dark">{{ $pool->available_spots }}</strong></span>
                            <span>Celkovo: <strong class="text-dark">{{ $pool->capacity }}</strong></span>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info border-0 shadow-sm">
                    Momentálne nie sú evidované žiadne aktívne bazény.
                </div>
            </div>
        @endforelse
    </div>
@endsection
