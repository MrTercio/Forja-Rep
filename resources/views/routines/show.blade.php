@extends('layouts.app')

@section('title', $routine->name)

@section('content')
<section class="form-page container">
    <a class="back-link" href="{{ route('routines.index') }}">← Todas las rutinas</a>
    <div class="routine-detail-heading">
        <div><span class="difficulty-pill difficulty-{{ $routine->difficulty }}">{{ ['beginner' => 'Principiante', 'intermediate' => 'Intermedio', 'advanced' => 'Avanzado'][$routine->difficulty] ?? $routine->difficulty }}</span><h1>{{ $routine->name }}</h1><p>{{ $routine->description ?: 'Una rutina para mantener el ritmo y avanzar sesión a sesión.' }}</p><span class="muted">{{ $routine->user?->name ?? 'Rutina oficial Forja Rep' }} · {{ $routine->exercises->count() }} ejercicios</span></div>
        @auth
            @if ((int) $routine->user_id === (int) auth()->id() && ! $routine->is_template)
                <div class="owner-actions"><a class="button button-outline button-small" href="{{ route('routines.edit', $routine) }}">Editar</a><form method="POST" action="{{ route('routines.destroy', $routine) }}" onsubmit="return confirm('¿Eliminar esta rutina?')">@csrf @method('DELETE')<button class="delete-button" type="submit">Eliminar</button></form></div>
            @endif
        @endauth
    </div>

    <div class="exercise-list">
        @foreach ($routine->exercises as $index => $exercise)
            <article class="exercise-row"><span class="exercise-index">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span><div class="exercise-info"><h2>{{ $exercise->name }}</h2><p>{{ $exercise->instructions ?: $exercise->muscle_group }}</p></div><div class="exercise-prescription"><strong>{{ $exercise->pivot->sets }} × {{ $exercise->pivot->reps }}</strong><span>{{ $exercise->pivot->rest_seconds }} s descanso</span></div></article>
        @endforeach
    </div>

    @auth
        <div class="complete-card"><div><span class="tiny-label">AL TERMINAR</span><h2>Registra tu sesión</h2><p>Obtendrás {{ min(100, 30 + 10 * $routine->exercises->count()) }} XP por completar esta rutina.</p></div><form method="POST" action="{{ route('routines.complete', $routine) }}" class="complete-form">@csrf<div class="field"><label for="duration_minutes">Duración (minutos)</label><input id="duration_minutes" name="duration_minutes" type="number" min="5" max="240" value="{{ old('duration_minutes', 30) }}" required>@error('duration_minutes')<p class="field-error">{{ $message }}</p>@enderror</div><div class="field"><label for="notes">Notas <span class="muted">(opcional)</span></label><input id="notes" name="notes" type="text" maxlength="500" value="{{ old('notes') }}" placeholder="¿Cómo te fue?"></div><button class="button" type="submit">Marcar como completada <span aria-hidden="true">✓</span></button></form></div>
    @else
        <div class="complete-card"><div><span class="tiny-label">¿LISTO PARA ENTRENAR?</span><h2>Guarda tu progreso</h2><p>Inicia sesión para registrar esta sesión y ganar experiencia.</p></div><a class="button" href="{{ route('login') }}">Iniciar sesión <span aria-hidden="true">→</span></a></div>
    @endauth
</section>
@endsection