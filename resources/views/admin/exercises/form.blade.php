@extends('layouts.app')

@section('title', $exercise->exists ? 'Editar ejercicio' : 'Añadir ejercicio')

@section('content')
<section class="form-page container">
    <a class="back-link" href="{{ route('admin.exercises.index') }}">← Volver al catálogo</a>
    <div class="form-page-heading"><p class="eyebrow">PANEL DE ADMINISTRACIÓN</p><h1>{{ $exercise->exists ? 'Editar ejercicio' : 'Añadir ejercicio' }}</h1><p>Escribe indicaciones claras para que cada persona pueda entrenar con seguridad.</p></div>
    <form method="POST" action="{{ $exercise->exists ? route('admin.exercises.update', $exercise) : route('admin.exercises.store') }}" class="routine-form">
        @csrf @if ($exercise->exists) @method('PUT') @endif
        <div class="field"><label for="name">Nombre del ejercicio</label><input id="name" name="name" type="text" maxlength="100" value="{{ old('name', $exercise->name) }}" required>@error('name')<p class="field-error">{{ $message }}</p>@enderror</div>
        <div class="field"><label for="muscle_group">Grupo muscular</label><input id="muscle_group" name="muscle_group" type="text" maxlength="60" value="{{ old('muscle_group', $exercise->muscle_group) }}" required>@error('muscle_group')<p class="field-error">{{ $message }}</p>@enderror</div>
        <div class="field"><label for="equipment">Material <span class="muted">(opcional)</span></label><input id="equipment" name="equipment" type="text" maxlength="100" value="{{ old('equipment', $exercise->equipment) }}" placeholder="Sin material, mancuernas…">@error('equipment')<p class="field-error">{{ $message }}</p>@enderror</div>
        <div class="field"><label for="instructions">Indicaciones <span class="muted">(opcional)</span></label><textarea id="instructions" name="instructions" rows="4" maxlength="2000">{{ old('instructions', $exercise->instructions) }}</textarea>@error('instructions')<p class="field-error">{{ $message }}</p>@enderror</div>
        <button class="button" type="submit">{{ $exercise->exists ? 'Guardar cambios' : 'Añadir al catálogo' }} <span aria-hidden="true">→</span></button>
    </form>
</section>
@endsection