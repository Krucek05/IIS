@extends('layouts.app')

@section('title', 'Prehľad - Mestský Bazén')

@section('content')
    <div>
        <p>Mestsky bazen - recepcia@mestskybazen.cz - +420 000 000 000</p>
        <p>Ceny su uvedene v CZK</p>
        <h1>Prehlad bazena</h1>
        <p>{{ $currentDateTime }} | Dnes otvorene: {{ $todayHours }}</p>
        <h4>Aktualna obsadenost</h4>
        <p>Posledna aktualizacia: {{ $lastUpdated }} - <a href="{{ route('overview') }}">Obnovit</a></p>
        <div id="poolsList">
            @foreach ($pools as $pool)
                <div>
                    <h4>{{ $pool->name }}</h4>
                    <p>{{ $pool->type }}</p>
                    <h1>{{ $pool->current_visitors }} / {{ $pool->capacity }}</h1>
                    <p>navstevnikov</p>
                    <h6>{{ $pool->capacity - $pool->current_visitors }} - pocet volnych</h6>
                </div>
            @endforeach
        </div>
        <div id="courseOverview">
            <h4>Ponuka kurzov</h4>
            <p>Vyberte si kurz. Na prihlásenie do kurzu potrebujete zakazniocky ucet.</p>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Kurz</th>
                            <th>Instruktor</th>
                            <th>Termin</th>
                            <th>Obsadenost</th>
                            <th>Cena</th>
                            <th>Akcia</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($courses as $course)
                            <tr>
                                <td>{{ $course->name }}</td>
                                <td>{{ $course->instructor_name }}</td>
                                <td>{{ $course->schedule }}</td>
                                <td>{{ $course->enrollments_count }} / {{ $course->capacity }}</td>
                                <td>{{ $course->price }} CZK</td>
                                <td><button @disabled($course->enrollments_count >= $course->capacity)>{{ $course->enrollments_count >= $course->capacity ? 'Kurz je obsadeny' : 'Detail a registracia'}}</button>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>
        <div>
            <div>
                <h4>Cennik vstupov</h4>
                <p>Vstupy pre jednu osobu. Zakupene vstupy najdete vo svojom ucte.</p>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Typ vstupu</th>
                                <th>Platnost</th>
                                <th>Cena</th>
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
            <div>
                <h4>Otvaracie hodiny</h4>
                <p>Recepcia sa zatvara 30 minut pred koncom prevadzky.</p>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Den</th>
                                <th>Cas</th>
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
                    <p>Vonkajsi bazen je v prevadzke do *datum*, denn *cas* podla pocasia.</p>
                </div>
            </div>
        </div>
        <div>
            <p>Pri plnej kapacite nie je mozny dalsi vstup do bazena. Aktualnu obsaenost overuje recepcia pri prichode.</p>
        </div>
    </div>
@endsection