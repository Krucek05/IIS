@extends('layouts.app')

@section('title', 'Prehľad - Mestský Bazén')

@section('content')
    <!-- pool overview -->
    <div>
        <div class="d-flex justify-content-between mb-5">
            <p class="small">Mestský bazén · recepcia@mestskybazen.cz · +420 555 123 456</p>
            <p class="small">Ceny sú uvedené v CZK.</p>
        </div>
        <h1 class="fw-bold">Prehľad bazéna</h1>
        <p>{{ $currentDateTime }} · Otvorené dnes: {{ $todayHours }}</p>
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold">Aktuálna obsadenosť</h3>
            <p>Posledná aktualizácia: {{ $lastUpdated }} · <a href="{{ route('overview') }}">Obnoviť</a></p>
        </div>
        
        <div id="poolsList" class="d-flex flex-nowrap overflow-x-auto py-2 my-2">
            @foreach ($pools as $pool)
                @php
                    $isFull = $pool->current_visitors >= $pool->capacity;
                    $freeSpots = max(0, $pool->capacity - $pool->current_visitors);
                @endphp
                <div class="shadow-sm border rounded-3 py-4 px-4 bg-white my-2 me-4">
                    <h4>{{ $pool->name }}</h4>
                    <p>{{ $pool->type }} · {{ number_format($pool->water_temperature ?? 27.0, 1) }} °C</p>
                    <div class="d-flex align-items-center">
                        <h1 class="my-0 py-0 me-3">{{ $pool->current_visitors }} / {{ $pool->capacity }}</h1>
                        <p class="my-0 py-0 text-secondary">návštevníkov</p>
                    </div>
                    @if ($isFull)
                        <span class="badge-status-danger mt-3">Plný · vstup pozastavený</span>
                    @else
                        <span class="badge-status-success mt-3">Voľné · {{ $freeSpots }} miest</span>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- course offerings -->
        <div id="courseOverview" class="shadow-sm border rounded-3 py-4 px-4 bg-white my-4">
            <h3 class="fw-bold mb-1">Ponuka kurzov</h3>
            <p class="mb-3">Vyberte si kurz. Na prihlásenie do kurzu potrebujete zákaznícky účet.</p>
            <div class="table-responsive border rounded-3 overflow-hidden">
                <table class="table custom-table align-middle">
                    <thead>
                        <tr>
                            <th scope="col">Kurz</th>
                            <th scope="col">Inštruktor</th>
                            <th scope="col">Termín</th>
                            <th scope="col">Obsadenosť</th>
                            <th scope="col">Cena</th>
                            <th scope="col">Akcia</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($courses as $course)
                            @php
                                $isCourseFull = $course->enrollments_count >= $course->capacity;
                            @endphp
                            <tr>
                                <td>{{ $course->name }}</td>
                                <td>{{ $course->instructor_name ?? ($course->instructor ? $course->instructor->first_name . ' ' . $course->instructor->last_name : 'Inštruktor') }}</td>
                                <td>{{ $course->schedule }}</td>
                                <td>
                                    @if ($isCourseFull)
                                        <span class="badge-status-danger">{{ $course->enrollments_count }} / {{ $course->capacity }} · Plný</span>
                                    @else
                                        <span class="badge-status-success">{{ $course->enrollments_count }} / {{ $course->capacity }} · Voľné</span>
                                    @endif
                                </td>
                                <td>{{ $course->price }} CZK</td>
                                <td>
                                    @if ($isCourseFull)
                                        <button class="btn btn-sm px-3 text-secondary" style="background-color: #eaedf0; border-color: #eaedf0;" disabled>Kurz je obsadený</button>
                                    @else
                                        <a href="{{ route('courses.index') }}" class="btn btn-outline-primary btn-sm px-3 fw-bold">Detail a registrácia</a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ticket prices and opening hours -->
        <div class="row g-4 my-2">
            <div class="col-12 col-lg-6">
                <div class="shadow-sm border rounded-3 py-4 px-4 bg-white h-100">
                    <h3 class="fw-bold mb-1">Cenník vstupov</h3>
                    <p class="mb-3">Vstupy pre jednu osobu. Zakúpené vstupy nájdete vo svojom účte.</p>
                    <div class="table-responsive border rounded-3 overflow-hidden">
                        <table class="table custom-table align-middle">
                            <thead>
                                <tr>
                                    <th scope="col">Typ vstupu</th>
                                    <th scope="col">Platnosť</th>
                                    <th scope="col">Cena</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($ticketTypes as $type)
                                    <tr>
                                        <td>{{ $type->name }}</td>
                                        <td>{{ $type->validity }}</td>
                                        <td>{{ $type->price }} CZK</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="shadow-sm border rounded-3 py-4 px-4 bg-white h-100 d-flex flex-column">
                    <h3 class="fw-bold mb-1">Otváracie hodiny</h3>
                    <p class="mb-3">Recepcia sa zatvára 30 minút pred koncom prevádzky.</p>
                    <div class="table-responsive border rounded-3 overflow-hidden">
                        <table class="table custom-table align-middle">
                            <thead>
                                <tr>
                                    <th scope="col">Deň</th>
                                    <th scope="col">Čas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($openingHours as $hours)
                                    <tr>
                                        <td>{{ $hours['day'] }}</td>
                                        <td>{{ $hours['time'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="small text-secondary p-0 my-auto">Vonkajší bazén je v prevádzke do 11. 10. 2026, denne 10:00 – 18:00 podľa počasia.</p>
                </div>
            </div>
        </div>

        <div class="rounded-3 p-3 my-4" style="background-color: #eaf6fa;">
            <p class="m-0" style="color: #0882a7 !important;">Pri plnej kapacite nie je možný ďalší vstup do bazéna. Aktuálnu obsadenosť overuje recepcia pri príchode.</p>
        </div>
    </div>
@endsection
