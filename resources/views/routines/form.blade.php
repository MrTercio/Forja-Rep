@extends('layouts.app')

@section('title', $routine->exists ? 'Editar rutina' : 'Crear rutina')

@section('content')
<section class="form-page container">
    <a class="back-link" href="{{ $routine->exists ? route('routines.show', $routine) : route('routines.index') }}">← Volver a rutinas</a>
    <div class="form-page-heading"><p class="eyebrow">DISEÑA TU ENTRENAMIENTO</p><h1>{{ $routine->exists ? 'Editar rutina' : 'Crea una rutina' }}</h1><p>Elige ejercicios y define una propuesta clara para cada sesión.</p></div>
    <form method="POST" action="{{ $routine->exists ? route('routines.update', $routine) : route('routines.store') }}" class="routine-form">
        @csrf
        @if ($routine->exists) @method('PUT') @endif
        <div class="field"><label for="name">Nombre de la rutina</label><input id="name" name="name" type="text" maxlength="100" value="{{ old('name', $routine->name) }}" required>@error('name')<p class="field-error">{{ $message }}</p>@enderror</div>
        <div class="field"><label for="description">Descripción <span class="muted">(opcional)</span></label><textarea id="description" name="description" rows="3" maxlength="2000">{{ old('description', $routine->description) }}</textarea>@error('description')<p class="field-error">{{ $message }}</p>@enderror</div>
        <div class="field"><label for="difficulty">Nivel recomendado</label><select id="difficulty" name="difficulty" required>@foreach (['beginner' => 'Principiante', 'intermediate' => 'Intermedio', 'advanced' => 'Avanzado'] as $value => $label)<option value="{{ $value }}" @selected(old('difficulty', $routine->difficulty ?: 'beginner') === $value)>{{ $label }}</option>@endforeach</select>@error('difficulty')<p class="field-error">{{ $message }}</p>@enderror</div>
        <div class="field">
    <label for="location">Lugar de entrenamiento</label>
    <select id="location" name="location" required>
        @foreach (['home' => 'Casa', 'gym' => 'Gimnasio', 'both' => 'Ambos'] as $value => $label)
            <option value="{{ $value }}"
                @selected(old('location', $routine->location ?? 'both') === $value)>
                {{ $label }}
            </option>
        @endforeach
    </select>
    @error('location')
        <p class="field-error">{{ $message }}</p>
    @enderror
</div>
        <fieldset class="exercise-picker">
    <legend>Selecciona tus ejercicios</legend>

    @error('exercises')
        <p class="field-error">{{ $message }}</p>
    @enderror

    @foreach ($exercises as $exercise)
        @php
            $settings = old(
                'settings.'.$exercise->id,
                $exerciseSettings[$exercise->id] ?? [
                    'sets' => 3,
                    'reps' => '8-12',
                    'rest_seconds' => 60,
                ]
            );
        @endphp

        <fieldset class="exercise-picker">
            <legend>
                <label>
                    <input
                        type="checkbox"
                        name="exercises[]"
                        value="{{ $exercise->id }}"
                        @checked(in_array($exercise->id, old('exercises', $selectedExercises)))
                    >
                    {{ $exercise->name }}
                </label>
            </legend>

            <div class="field">
                <label>Series</label>
                <input type="number" min="1" max="10"
                    name="settings[{{ $exercise->id }}][sets]"
                    value="{{ $settings['sets'] }}" required>
            </div>

            <div class="field">
                <label>Repeticiones</label>
                <input type="text" maxlength="30"
                    name="settings[{{ $exercise->id }}][reps]"
                    value="{{ $settings['reps'] }}" required>
            </div>

            <div class="field">
                <label>Descanso en segundos</label>
                <input type="number" min="0" max="600"
                    name="settings[{{ $exercise->id }}][rest_seconds]"
                    value="{{ $settings['rest_seconds'] }}" required>
            </div>
        </fieldset>
    @endforeach
</fieldset>
        <label class="check-field share-field"><input type="checkbox" name="is_public" value="1" @checked(old('is_public', $routine->exists ? $routine->is_public : true))><span>Compartir esta rutina con la comunidad</span></label>
        <p class="form-hint">Cada ejercicio empezará con 3 series, 8–12 repeticiones y 60 segundos de descanso. Podrás personalizarlo después.</p>
        <button class="button" type="submit" @disabled($exercises->isEmpty())>{{ $routine->exists ? 'Guardar cambios' : 'Crear rutina' }} <span aria-hidden="true">→</span></button>
    </form>
</section>
@endsection