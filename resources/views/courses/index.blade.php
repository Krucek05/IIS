@extends('layouts.app')

@section('title', 'Ponuka kurzov - Mestský Bazén')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="mb-1">Ponuka kurzov</h1>
            <p class="text-secondary mb-0">Vyberte si z našej ponuky plaveckých kurzov pre deti aj dospelých.</p>
        </div>
    </div>

    @error('course')
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @enderror

    <div class="row g-4">
        @forelse ($courses as $course)
            @php
                $isObject = is_object($course);
                $name = $isObject ? $course->name : ($course['name'] ?? 'Kurz');
                $desc = $isObject ? $course->description : ($course['description'] ?? '');
                $capacity = $isObject ? $course->capacity : ($course['capacity'] ?? '-');
                $spots = $isObject ? ($course->available_spots ?? $capacity) : ($course['available_spots'] ?? $capacity);
                $price = $isObject ? $course->price : ($course['price'] ?? null);
                $status = $isObject ? $course->status : ($course['status'] ?? 'in_progress');
                $instructor = $isObject && $course->instructor ? ($course->instructor->first_name . ' ' . $course->instructor->last_name) : null;
                $canEnroll = $status === 'in_progress' && $spots > 0;
            @endphp
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm border-0 h-100 d-flex flex-column">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title fw-bold text-dark mb-0">{{ $name }}</h5>
                            @if ($spots > 0 && $status === 'in_progress')
                                <span class="badge bg-success">Voľné miesta</span>
                            @else
                                <span class="badge bg-secondary">Obsadené</span>
                            @endif
                        </div>

                        @if ($desc)
                            <p class="card-text text-secondary small flex-grow-1 mb-3">{{ $desc }}</p>
                        @else
                            <div class="flex-grow-1"></div>
                        @endif

                        <ul class="list-unstyled small text-secondary mb-3">
                            @if ($instructor)
                                <li class="mb-1"><strong>Inštruktor:</strong> {{ $instructor }}</li>
                            @endif
                            <li class="mb-1"><strong>Voľné miesta:</strong> {{ $spots }} z {{ $capacity }}</li>
                            @if ($price !== null)
                                <li><strong>Cena:</strong> {{ number_format((float)$price, 2) }} €</li>
                            @endif
                        </ul>

                        <div class="mt-auto pt-2 border-top">
                            @auth
                                @if ($canEnroll)
                                    <form method="POST" action="{{ route('courses.enroll', is_object($course) ? $course->id : $course['id']) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-primary w-100">Prihlásiť sa na kurz</button>
                                    </form>
                                @else
                                    <button class="btn btn-secondary w-100" disabled>Zápis nedostupný</button>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn btn-outline-primary w-100">Prihláste sa pre zápis</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info border-0 shadow-sm">
                    Momentálne nie sú k dispozícii žiadne otvorené kurzy.
                </div>
            </div>
        @endforelse
    </div>
@endsection
