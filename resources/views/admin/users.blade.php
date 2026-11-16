@extends('layouts.app')

@section('title', 'Správa používateľov - Mestský Bazén')

@section('content')
    <h2 class="fw-bolder mb-1">Správa používateľov</h2>
    <p class="text-secondary mb-4">Používatelia, roly a pridávanie inštruktorov.</p>

    {{-- TODO: Filter / vyhľadávanie + tabuľka $users (POST/PATCH formuláre na admin.users.update a admin.instructors.store) --}}
    <div class="shadow-sm border rounded-3 p-4 bg-white">
        <p class="text-secondary m-0">Načítaných používateľov: {{ $users->count() }}</p>
    </div>

    
    <form method="GET" action="{{ route('admin.users.index') }}">
        <select name="role" class="form-select">
            <option value="">Všetky role</option>
            <option value="instructor" @selected(request('role') === 'instructor')>Inštruktor</option>
            <option value="admin" @selected(request('role') === 'admin')>Admin</option>
            <option value="user" @selected(request('role') === 'user')>Používateľ</option>
        </select>
        <button type="submit" class="btn btn-outline-primary">Filtrovať</button>
    </form>

@endsection
