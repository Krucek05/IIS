@extends('layouts.app')

@section('title', 'Ponuka kurzov - Mestský Bazén')

@section('content')
    <h1 class="mb-3">Ponuka kurzov</h1>
    <p class="text-secondary mb-4">Ukážkové údaje — zatiaľ bez databázy.</p>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <ul class="list-group list-group-flush">
                @forelse ($courses as $course)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        {{ $course['name'] }}
                        <span class="badge bg-primary rounded-pill">Kapacita: {{ $course['capacity'] }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-secondary">Žiadne kurzy nie sú momentálne v ponuke.</li>
                @endforelse
            </ul>
        </div>
    </div>
@endsection
