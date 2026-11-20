@extends('layouts.app')

@section('title', 'Ponuka kurzov - Mestský Bazén')

@section('content')
    <div>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="fw-bold mb-1">Ponuka plaveckých kurzov</h1>
                <p class="text-secondary mb-0">Prehľad vypísaných kurzov, rozvrhu lekcií v bazénoch a voľnej kapacity.</p>
            </div>
            @auth
                <a href="{{ route('customer.history') }}" class="btn btn-outline-primary px-3 py-2 fw-semibold">Moje prihlásenia</a>
            @endauth
        </div>

        @error('course')
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                {{ $message }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @enderror

        <div class="shadow-sm border rounded-3 py-4 px-4 bg-white my-4">
            <div class="table-responsive border rounded-3 overflow-hidden">
                <table class="table custom-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Kurz a popis</th>
                            <th scope="col">Inštruktor</th>
                            <th scope="col">Rozvrh lekcií a bazén</th>
                            <th scope="col">Obsadenosť</th>
                            <th scope="col">Cena</th>
                            <th scope="col">Akcia</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($courses as $course)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $course->name }}</div>
                                    <div class="text-secondary small">{{ $course->description }}</div>
                                </td>
                                <td>
                                    {{ $course->instructor ? $course->instructor->first_name . ' ' . $course->instructor->last_name : 'Bez inštruktora' }}
                                </td>
                                <td>
                                    @forelse ($course->lessons as $lesson)
                                        <div class="small">
                                            <strong>{{ $lesson->pool?->name ?? 'Bazén' }}:</strong>
                                            {{ substr((string) $lesson->starts_at, 0, 5) }} – {{ substr((string) $lesson->ends_at, 0, 5) }}
                                        </div>
                                    @empty
                                        <span class="text-secondary small">Bez vypísaných lekcií</span>
                                    @endforelse
                                </td>
                                <td>
                                    @if ($course->isFull())
                                        <span class="badge-status-danger">{{ $course->enrolledCount() }} / {{ $course->capacity }} · Plný</span>
                                    @else
                                        <span class="badge-status-success">{{ $course->enrolledCount() }} / {{ $course->capacity }} · Voľné ({{ $course->available_spots }})</span>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $course->price }} CZK</td>
                                <td>
                                    @auth
                                        @if (in_array($course->id, $enrolledCourseIds ?? [], true))
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="badge-status-success">Prihlásený</span>
                                                <form method="POST" action="{{ route('courses.unenroll', $course) }}" class="m-0">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm px-3 fw-semibold">Odhlásiť sa</button>
                                                </form>
                                            </div>
                                        @elseif ($course->isFull() || $course->status !== 'in_progress')
                                            <button class="btn btn-disabled-soft text-secondary px-3 py-2 fw-semibold" disabled>Kurz je obsadený</button>
                                        @else
                                            <form method="POST" action="{{ route('courses.enroll', $course) }}" class="m-0">
                                                @csrf
                                                <button type="submit" class="btn btn-primary px-3 py-2 fw-semibold">Prihlásiť sa</button>
                                            </form>
                                        @endif
                                    @else
                                        @if ($course->isFull() || $course->status !== 'in_progress')
                                            <button class="btn btn-disabled-soft text-secondary px-3 py-2 fw-semibold" disabled>Kurz je obsadený</button>
                                        @else
                                            <a href="{{ route('login') }}" class="btn btn-outline-primary px-3 py-2 fw-semibold">Prihlásiť sa na zápis</a>
                                        @endif
                                    @endauth
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-secondary py-4">Momentálne nie sú v ponuke žiadne kurzy.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection