@extends('layouts.app')

@section('title', 'Prehľad - Mestský Bazén')

@section('content')
    <!-- pool overview -->
    <div>
        <div class="d-flex justify-content-between mb-5">
            <p class="small">Mestský bazén · recepcia@mestskybazen.cz · +420 555 123 456</p>
            <p class="small">Ceny sú uvedené v CZK.</p>
        </div>
        <h1 class="fw-bold mb-1">Prehľad bazéna</h1>
        <p class="text-secondary mb-4">{{ $currentDateTime }} · Otvorené dnes: {{ $todayHours }}</p>
        <div class="d-flex justify-content-between">
            <h3 class="fw-bold">Aktuálna obsadenosť</h3>
            <p>Posledná aktualizácia: {{ $lastUpdated }} · <a href="{{ route('overview') }}">Obnoviť</a></p>
        </div>
        
        <div id="poolsList" class="d-flex flex-nowrap overflow-x-auto py-2 my-2">
            @forelse ($pools as $pool)
                <div class="shadow-sm border rounded-3 py-4 px-4 bg-white my-2 me-4">
                    <h4>{{ $pool->name }}</h4>
                    <p>{{ $pool->type }} · {{ number_format($pool->water_temperature ?? 27.0, 1) }} °C</p>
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
                        @forelse ($courses as $course)
                            <tr>
                                <td>{{ $course->name }}</td>
                                <td>{{ $course->instructor ? $course->instructor->first_name . ' ' . $course->instructor->last_name : 'Bez inštruktora' }}</td>
                                <td>{{ $course->scheduleLabel() }}</td>
                                <td>
                                    @if ($course->isFull())
                                        <span class="badge-status-danger">{{ $course->enrolledCount() }} / {{ $course->capacity }} · Plný</span>
                                    @else
                                        <span class="badge-status-success">{{ $course->enrolledCount() }} / {{ $course->capacity }} · Voľné</span>
                                    @endif
                                </td>
                                <td>{{ $course->price }} CZK</td>
                                <td>
                                    @if ($course->isFull())
                                        <button class="btn btn-disabled-soft text-secondary px-3 py-2 fw-semibold" disabled>Kurz je obsadený</button>
                                    @else
                                        <a href="{{ route('courses.index') }}" class="btn btn-outline-primary px-3 py-2 fw-semibold">Detail a registrácia</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-secondary py-3">Momentálne nie sú vypísané žiadne kurzy.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ticket prices and opening hours -->
        <div id="informacie" class="row g-4 my-2">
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
                                @forelse ($ticketTypes as $type)
                                    <tr>
                                        <td>{{ $type->name }}</td>
                                        <td>{{ $type->validityLabel() }}</td>
                                        <td>{{ $type->price }} CZK</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-secondary py-3">Momentálne nie sú dostupné žiadne typy vstupov.</td>
                                    </tr>
                                @endforelse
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
                                @forelse ($openingHours as $hours)
                                    <tr>
                                        <td>{{ $hours['day'] }}</td>
                                        <td>{{ $hours['time'] }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center text-secondary py-3">Otváracie hodiny nie sú zadané.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <p class="small text-secondary p-0 my-auto">Vonkajší bazén je v prevádzke do 11. 10. 2026, denne 10:00 – 18:00 podľa počasia.</p>
                </div>
            </div>
        </div>

        <div class="rounded-3 p-3 my-4 info-banner-soft">
            <p class="m-0">Pri plnej kapacite nie je možný ďalší vstup do bazéna. Aktuálnu obsadenosť overuje recepcia pri príchode.</p>
        </div>
    </div>
@endsection
