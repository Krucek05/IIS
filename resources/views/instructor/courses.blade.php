@extends('layouts.app')

@section('title', 'Správa kurzov - Mestský Bazén')

@section('content')
    <h1 class="fw-bold mb-1">Správa kurzov</h1>
    <p class="text-secondary mb-4">Evidencia kurzov, kapacít a termínov lekcií. Účastníkov spravujete v dochádzke.</p>

    <!-- course list section -->
    <div class="shadow-sm border rounded-3 py-4 px-4 bg-white my-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">Zoznam kurzov</h4>
            <a href="{{ route('instructor.courses.index', ['create' => 1]) }}#courseForm" class="btn btn-primary px-3 py-2 fw-semibold">
                + Nový kurz
            </a>
        </div>

        <!-- search and filter form -->
        <form method="GET" action="{{ route('instructor.courses.index') }}" class="row g-3 align-items-end mb-3">
            <div class="col-12 col-md-7">
                <label class="form-label fw-bold small mb-1" for="courseSearch">Hľadať podľa názvu alebo inštruktora</label>
                <input type="text" name="search" id="courseSearch" class="form-control" placeholder="Plávanie" value="{{ request('search') }}">
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label fw-bold small mb-1" for="statusFilter">Stav</label>
                <select name="status" id="statusFilter" class="form-select">
                    <option value="">Všetky stavy</option>
                    <option value="in_progress" @selected(request('status') === 'in_progress')>Otvorený na prihlasovanie</option>
                    <option value="completed" @selected(request('status') === 'completed')>Ukončený</option>
                    <option value="cancelled" @selected(request('status') === 'cancelled')>Zrušený</option>
                </select>
            </div>
            <div class="col-12 col-md-2">
                <button type="submit" class="btn btn-outline-primary px-3 py-2 fw-semibold w-100">Hľadať</button>
            </div>
        </form>

        <!-- courses table -->
        <div class="table-responsive border rounded-3 overflow-hidden mb-3">
            <table class="table custom-table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Kurz</th>
                        <th scope="col">Inštruktor</th>
                        <th scope="col">Bazén</th>
                        <th scope="col">Kapacita</th>
                        <th scope="col">Cena</th>
                        <th scope="col">Stav</th>
                        <th scope="col">Akcia</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($courses as $course)
                        <tr>
                            <td class="fw-semibold text-dark">{{ $course->name }}</td>
                            <td>{{ $course->instructor ? $course->instructor->first_name . ' ' . $course->instructor->last_name : 'Bez inštruktora' }}</td>
                            <td>{{ $course->lessons->first()?->pool?->name ?? 'Plavecký bazén' }}</td>
                            <td>{{ $course->enrolledCount() }} / {{ $course->capacity }}</td>
                            <td>{{ number_format($course->price, 0, ',', ' ') }} CZK</td>
                            <td>
                                @if ($course->status === 'completed')
                                    <span class="badge-status-neutral">Ukončený</span>
                                @elseif ($course->isFull())
                                    <span class="badge-status-danger">Plný</span>
                                @elseif ($course->status === 'cancelled')
                                    <span class="badge-status-danger">Zrušený</span>
                                @else
                                    <span class="badge-status-success">Otvorený</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('instructor.courses.index', array_filter(['search' => request('search'), 'status' => request('status'), 'edit' => $course->id])) }}#courseForm"
                                    class="fw-semibold text-decoration-none" style="color: #0882a7;">
                                    Upraviť
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-3">Žiadne kurzy nezodpovedajú zadaným kritériám.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (request('search'))
            <p class="text-secondary small mb-0">{{ $courses->count() }} {{ $courses->count() === 1 ? 'kurz zodpovedá' : 'kurzy zodpovedajú' }} vyhľadávaniu „{{ request('search') }}“.</p>
        @else
            <p class="text-secondary small mb-0">Celkovo kurzov v ponuke: {{ $courses->count() }}</p>
        @endif
    </div>

    <!-- course form section -->
    @if ($editingCourse || request()->boolean('create'))
    <div class="shadow-sm border rounded-3 py-4 px-4 bg-white my-4" id="courseForm">
        <h4 class="fw-bold mb-1">
            {{ $editingCourse ? 'Upraviť kurz: ' . $editingCourse->name : 'Nový kurz' }}
        </h4>
        <p class="text-secondary small mb-1">
            {{ $editingCourse ? 'Zmeny termínov a kapacity sa prejavia v ponuke pre zákazníkov.' : 'Vytvorenie nového kurzu a rozvrhu lekcií pre zákazníkov.' }}
        </p>
        <p class="text-secondary small mb-4">Polia označené * sú povinné. Ostatné polia sú voliteľné.</p>

        <form method="POST" action="{{ $editingCourse ? route('instructor.courses.update', $editingCourse) : route('instructor.courses.store') }}">
            @csrf
            @if ($editingCourse)
                @method('PATCH')
            @endif

            <div class="row g-4 align-items-start">
                <!-- left column course fields -->
                <div class="col-12 col-lg-6">
                    <div class="mb-3">
                        <label for="courseNameInput" class="form-label fw-bold small mb-1">Názov kurzu *</label>
                        <input type="text" name="name" id="courseNameInput" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $editingCourse?->name) }}" required maxlength="30" placeholder="Plávanie pre dospelých">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-sm-6">
                            <label for="courseInstructorSelect" class="form-label fw-bold small mb-1">Inštruktor *</label>
                            <select name="instructor_id" id="courseInstructorSelect" class="form-select" required>
                                @foreach ($instructors as $instructor)
                                    <option value="{{ $instructor->id }}" @selected(old('instructor_id', $editingCourse?->instructor_id ?? auth()->id()) == $instructor->id)>
                                        {{ $instructor->first_name }} {{ $instructor->last_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label for="coursePoolSelect" class="form-label fw-bold small mb-1">Bazén *</label>
                            <select id="coursePoolSelect" class="form-select">
                                @foreach ($pools as $pool)
                                    <option value="{{ $pool->id }}" @selected(old('pool_id', $editingCourse?->lessons->first()?->pool_id) == $pool->id)>
                                        {{ $pool->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-sm-6">
                            <label for="courseCapacityInput" class="form-label fw-bold small mb-1">Kapacita kurzu *</label>
                            <input type="number" name="capacity" id="courseCapacityInput" class="form-control @error('capacity') is-invalid @enderror"
                                min="{{ max(1, $editingCourse?->enrolledCount() ?? 1) }}" value="{{ old('capacity', $editingCourse?->capacity ?? 12) }}" required>
                            <div class="form-text text-secondary small">
                                @if ($editingCourse && $editingCourse->enrolledCount() > 0)
                                    Najmenej {{ $editingCourse->enrolledCount() }} prihlásených.
                                @else
                                    Počet osôb, najmenej 1 účastník.
                                @endif
                            </div>
                            @error('capacity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-sm-6">
                            <label for="coursePriceInput" class="form-label fw-bold small mb-1">Cena kurzu (CZK) *</label>
                            <input type="number" step="1" min="0" name="price" id="coursePriceInput" class="form-control @error('price') is-invalid @enderror"
                                value="{{ old('price', $editingCourse ? (int)$editingCourse->price : 1200) }}" required>
                            <div class="form-text text-secondary small">Cena za všetky lekcie.</div>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="courseStatusSelect" class="form-label fw-bold small mb-1">Stav *</label>
                        <select name="status" id="courseStatusSelect" class="form-select" required>
                            <option value="in_progress" @selected(old('status', $editingCourse?->status ?? 'in_progress') === 'in_progress')>Otvorený na prihlasovanie</option>
                            <option value="completed" @selected(old('status', $editingCourse?->status) === 'completed')>Ukončený</option>
                            <option value="cancelled" @selected(old('status', $editingCourse?->status) === 'cancelled')>Zrušený</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="courseDescInput" class="form-label fw-bold small mb-1">Popis *</label>
                        <textarea name="description" id="courseDescInput" class="form-control @error('description') is-invalid @enderror"
                            rows="3" required maxlength="512">{{ old('description', $editingCourse?->description ?? 'Kurz pre dospelých začiatočníkov. Správne dýchanie, splývanie a základy plaveckých štýlov v malej skupine.') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <p class="text-secondary small mt-3 mb-0">Po naplnení kapacity sa nové registrácie automaticky zablokujú. Kapacita kurzu nesmie prekročiť kapacitu bazéna.</p>
                </div>

                <!-- right column lesson schedule -->
                <div class="col-12 col-lg-6">
                    <h5 class="fw-bold mb-1">Termíny lekcií</h5>
                    <p class="text-secondary small mb-3">Dátum: DD. MM. RRRR · Čas: HH:MM. Nový riadok má predvolene dnešný dátum.</p>

                    <div class="table-responsive border rounded-3 overflow-hidden mb-3">
                        <table class="table custom-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Dátum *</th>
                                    <th scope="col">Od *</th>
                                    <th scope="col">Do *</th>
                                    <th scope="col">Akcia</th>
                                </tr>
                            </thead>
                            <tbody id="lessonTableBody">
                                @if ($editingCourse && $editingCourse->lessons->isNotEmpty())
                                    @foreach ($editingCourse->lessons as $lesson)
                                        <tr>
                                            <td>
                                                <input type="text" class="form-control form-control-sm" name="lesson_dates[]" value="{{ $lesson->starts_at ? date('d. m. Y', strtotime($lesson->starts_at)) : date('d. m. Y') }}">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm" name="lesson_starts[]" value="{{ $lesson->starts_at ? substr((string)$lesson->starts_at, 0, 5) : '16:00' }}">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm" name="lesson_ends[]" value="{{ $lesson->ends_at ? substr((string)$lesson->ends_at, 0, 5) : '17:00' }}">
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-link text-decoration-none p-0 fw-semibold" style="color: #0882a7;" onclick="removeLessonRow(this)">Odstrániť</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td><input type="text" class="form-control form-control-sm" name="lesson_dates[]" value="{{ date('d. m. Y') }}"></td>
                                        <td><input type="text" class="form-control form-control-sm" name="lesson_starts[]" value="16:00"></td>
                                        <td><input type="text" class="form-control form-control-sm" name="lesson_ends[]" value="17:00"></td>
                                        <td><button type="button" class="btn btn-link text-decoration-none p-0 fw-semibold" style="color: #0882a7;" onclick="removeLessonRow(this)">Odstrániť</button></td>
                                    </tr>
                                    <tr>
                                        <td><input type="text" class="form-control form-control-sm" name="lesson_dates[]" value="{{ date('d. m. Y', strtotime('+7 days')) }}"></td>
                                        <td><input type="text" class="form-control form-control-sm" name="lesson_starts[]" value="16:00"></td>
                                        <td><input type="text" class="form-control form-control-sm" name="lesson_ends[]" value="17:00"></td>
                                        <td><button type="button" class="btn btn-link text-decoration-none p-0 fw-semibold" style="color: #0882a7;" onclick="removeLessonRow(this)">Odstrániť</button></td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>

                    <button type="button" class="btn btn-outline-primary px-3 py-2 fw-semibold" onclick="addLessonRow()">
                        + Pridať termín
                    </button>
                </div>
            </div>

            <!-- action buttons footer -->
            <div class="d-flex align-items-center gap-2 pt-4 border-top mt-4">
                <button type="submit" class="btn btn-primary px-3 py-2 fw-semibold">
                    {{ $editingCourse ? 'Uložiť zmeny' : 'Vytvoriť kurz' }}
                </button>
                <a href="{{ route('instructor.courses.index') }}" class="btn btn-outline-secondary px-3 py-2 fw-semibold">
                    Zrušiť
                </a>
            </div>
        </form>
    </div>
    @endif
@endsection

@push('scripts')
<script>
    function addLessonRow() {
        const tbody = document.getElementById('lessonTableBody');
        if (!tbody) return;

        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input type="text" class="form-control form-control-sm" name="lesson_dates[]" value="{{ date('d. m. Y') }}"></td>
            <td><input type="text" class="form-control form-control-sm" name="lesson_starts[]" value="16:00"></td>
            <td><input type="text" class="form-control form-control-sm" name="lesson_ends[]" value="17:00"></td>
            <td><button type="button" class="btn btn-link text-decoration-none p-0 fw-semibold" style="color: #0882a7;" onclick="removeLessonRow(this)">Odstrániť</button></td>
        `;
        tbody.appendChild(tr);
    }

    function removeLessonRow(btn) {
        const row = btn.closest('tr');
        if (row) {
            const tbody = row.closest('tbody');
            if (tbody && tbody.children.length > 1) {
                row.remove();
            } else {
                row.querySelectorAll('input').forEach(input => input.value = '');
            }
        }
    }
</script>
@endpush
