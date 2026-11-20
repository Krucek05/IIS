@extends('layouts.app')

@section('title', 'Dochádzka na lekcii - Mestský Bazén')

@section('content')
    <h1 class="fw-bold mb-1">Dochádzka na lekcii</h1>
    <p class="text-secondary mb-4">Vyberte kurz a konkrétny termín. Dochádzku evidujete podľa mien prihlásených účastníkov.</p>

    @if (isset($errors) && $errors->any())
        <div class="alert alert-danger mb-4" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- selected lesson -->
    <div class="shadow-sm border rounded-3 py-4 px-4 bg-white my-4">
        <h4 class="fw-bold mb-3">Výber kurzu a termínu lekcie</h4>

        <form method="GET" action="{{ route('instructor.attendance.index') }}">
            <div class="row g-3 align-items-end mb-3">
                <div class="col-12 col-md-5">
                    <label for="courseSelect" class="form-label fw-bold small mb-1">Kurz *</label>
                    <select name="course_id" id="courseSelect" class="form-select" onchange="this.form.submit()">
                        <option value="" disabled @selected(!$selectedCourse)>-- Vyberte kurz --</option>
                        @forelse ($courses as $course)
                            <option value="{{ $course->id }}" @selected($selectedCourse && $selectedCourse->id == $course->id)>
                                {{ $course->name }}
                            </option>
                        @empty
                            <option value="">Žiadne dostupné kurzy</option>
                        @endforelse
                    </select>
                </div>

                <div class="col-12 col-md-5">
                    <label for="lessonSelect" class="form-label fw-bold small mb-1">Dostupné termíny lekcií *</label>
                    <select name="lesson_id" id="lessonSelect" class="form-select" @disabled(!$selectedCourse || $lessons->isEmpty()) onchange="this.form.submit()">
                        @if (!$selectedCourse)
                            <option value="">Najprv vyberte kurz vyššie</option>
                        @elseif ($lessons->isEmpty())
                            <option value="">Žiadne vypísané termíny pre tento kurz</option>
                        @else
                            @foreach ($lessons as $lesson)
                                <option value="{{ $lesson->id }}" @selected($selectedLesson && $selectedLesson->id == $lesson->id)>
                                    {{ $lesson->dateLabel() }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>

                <div class="col-12 col-md-2">
                    <button type="submit" class="btn btn-outline-primary w-100 py-2 fw-semibold" @disabled(!$selectedCourse)>
                        Zobraziť
                    </button>
                </div>
            </div>
        </form>

        @if ($selectedCourse && $selectedLesson)
            <p class="text-secondary small mb-0">
                Inštruktor: <strong class="text-dark">{{ $selectedCourse->instructor ? $selectedCourse->instructor->first_name . ' ' . $selectedCourse->instructor->last_name : auth()->user()->first_name . ' ' . auth()->user()->last_name }}</strong> ·
                Bazén: <strong class="text-dark">{{ $selectedLesson->pool?->name ?? 'Plavecký bazén' }}</strong> ·
                Prihlásených: <strong class="text-dark">{{ $enrollments->count() }} z {{ $selectedCourse->capacity ?? 12 }}</strong> ·
                Vybraný termín: <strong class="text-dark">{{ $selectedLesson->dateLabel() }}</strong>
            </p>
        @else
            <p class="text-secondary small mb-0">
                Zvoľte kurz. Systém načíta všetky dostupné termíny lekcií a automaticky predvolí aktuálny termín.
            </p>
        @endif
    </div>

    <!-- course participants -->
    <div class="shadow-sm border rounded-3 py-4 px-4 bg-white my-4">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
                <h4 class="fw-bold mb-1">Účastníci kurzu</h4>
                <p class="text-secondary small mb-0">Pre každého účastníka vyberte prítomný alebo neprítomný. Zmeny potvrďte tlačidlom Uložiť dochádzku.</p>
            </div>
            @if ($selectedLesson)
                <span class="badge-status-info">
                    {{ $selectedLesson->date && $selectedLesson->date->isToday() ? 'Aktuálna lekcia' : 'Vybraný termín' }}
                </span>
            @endif
        </div>

        @if ($selectedLesson)
            @php
                $presentCount = $attendances->where('is_present', true)->count();
                $absentCount = $attendances->where('is_present', false)->count();
            @endphp
            <form method="POST" action="{{ route('instructor.attendance.save', $selectedLesson->id) }}">
                @csrf
                <div class="table-responsive border rounded-3 overflow-hidden mb-4">
                    <table class="table custom-table align-middle">
                        <thead>
                            <tr>
                                <th>Účastník</th>
                                <th>E-mail</th>
                                <th>Registrácia</th>
                                <th>Dochádzka</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($enrollments as $enrollment)
                                @php
                                    $attendance = $attendances->get($enrollment->id);
                                    $isPresent = $attendance ? (bool) $attendance->is_present : true;
                                @endphp
                                <tr>
                                    <td class="fw-bold">{{ $enrollment->user_name ?? ($enrollment->user ? $enrollment->user->first_name . ' ' . $enrollment->user->last_name : 'Účastník #' . $enrollment->id) }}</td>
                                    <td class="text-secondary">{{ $enrollment->user_email ?? $enrollment->user?->email }}</td>
                                    <td>
                                        <span class="badge-status-success">
                                            {{ $enrollment->status === 'enrolled' ? 'Prihlásený' : ucfirst($enrollment->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-4">
                                            <div class="form-check m-0">
                                                <input class="form-check-input" type="radio"
                                                    name="attendance[{{ $enrollment->id }}]"
                                                    id="att_{{ $enrollment->id }}_p"
                                                    value="1"
                                                    @checked($isPresent)>
                                                <label class="form-check-label fw-bold" for="att_{{ $enrollment->id }}_p" style="color: #0882a7;">
                                                    Prítomný
                                                </label>
                                            </div>
                                            <div class="form-check m-0">
                                                <input class="form-check-input" type="radio"
                                                    name="attendance[{{ $enrollment->id }}]"
                                                    id="att_{{ $enrollment->id }}_n"
                                                    value="0"
                                                    @checked(!$isPresent)>
                                                <label class="form-check-label text-secondary" for="att_{{ $enrollment->id }}_n">
                                                    Neprítomný
                                                </label>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Na túto lekciu nie sú prihlásení žiadni účastníci.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <button type="submit" class="btn btn-primary px-3 py-2 fw-semibold" @disabled($enrollments->isEmpty())>
                        Uložiť dochádzku
                    </button>
                    <span class="text-secondary small">
                        Označených {{ $enrollments->count() }} z {{ $enrollments->count() }} ·
                        Prítomní: {{ $presentCount }} · Neprítomní: {{ $absentCount }}
                    </span>
                </div>
            </form>
        @elseif ($selectedCourse && $lessons->isEmpty())
            <div class="text-center text-muted py-4">
                Tento kurz zatiaľ nemá vypísané žiadne termíny lekcií.
            </div>
        @else
            <div class="text-center text-muted py-4">
                Najskôr vyberte kurz a termín lekcie v ponuke vyššie pre zobrazenie dochádzky.
            </div>
        @endif
    </div>

    @if ($selectedCourse)
        <!-- incident history -->
        <div class="shadow-sm border rounded-3 py-4 px-4 bg-white my-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold mb-0">História incidentov kurzu</h4>
                <button class="btn btn-outline-primary px-3 py-2 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#newIncidentCollapse">
                    + Nahlásiť incident
                </button>
            </div>

            <div class="collapse mb-4" id="newIncidentCollapse">
                <form method="POST" action="{{ route('instructor.incidents.store') }}" class="border rounded-3 p-3 bg-light">
                    @csrf
                    <input type="hidden" name="pool_id" value="{{ $selectedLesson?->pool_id ?? ($pools->first()?->id ?? 1) }}">
                    @if ($selectedLesson)
                        <input type="hidden" name="lesson_id" value="{{ $selectedLesson->id }}">
                    @endif

                    <h6 class="fw-bold mb-3">Záznam mimoriadnej udalosti</h6>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="incidentType" class="form-label fw-bold small">Typ incidentu *</label>
                            <select name="type" id="incidentType" class="form-select" required>
                                <option value="injury">Zdravotná ťažkosť / úraz</option>
                                <option value="technical">Technická porucha</option>
                                <option value="overcapacity">Prekročenie kapacity</option>
                                <option value="other">Iná udalosť</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label for="incidentDescription" class="form-label fw-bold small">Popis incidentu *</label>
                            <input type="text" name="description" id="incidentDescription" class="form-control" placeholder="Stručne popíšte, čo sa stalo..." required maxlength="512">
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-primary px-3 py-2 fw-semibold">Uložiť incident</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="table-responsive border rounded-3 overflow-hidden">
                <table class="table custom-table align-middle">
                    <thead>
                        <tr>
                            <th>Dátum a čas</th>
                            <th>Lekcia</th>
                            <th>Typ</th>
                            <th>Popis</th>
                            <th>Zaznamenal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($incidents as $incident)
                            <tr>
                                <td>{{ $incident->happened_at_formatted ?? (is_object($incident->happened_at) ? $incident->happened_at->format('d. m. Y · H:i') : (string)$incident->happened_at) }}</td>
                                <td>{{ $incident->lesson_label ?? ($incident->lesson ? (is_object($incident->lesson->starts_at) ? $incident->lesson->starts_at->format('d. m. · H:i') : substr((string)$incident->lesson->starts_at, 0, 5)) : 'Bez lekcie') }}</td>
                                <td>
                                    {{ match ($incident->type) {
                                        'injury' => 'Zdravotná ťažkosť',
                                        'technical' => 'Technická porucha',
                                        'overcapacity' => 'Prekročenie kapacity',
                                        default => $incident->type,
                                    } }}
                                </td>
                                <td>{{ $incident->description }}</td>
                                <td>{{ $incident->recorder_name ?? ($incident->recordedBy ? $incident->recordedBy->first_name . ' ' . $incident->recordedBy->last_name : 'Inštruktor') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Pre tento kurz zatiaľ nie sú zaznamenané žiadne incidenty.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
