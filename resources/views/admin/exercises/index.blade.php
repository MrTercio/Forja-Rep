@extends('layouts.app')

@section('title', 'Administrar ejercicios')

@section('content')
<section class="rankings-page container">
    <div class="page-heading page-heading-row"><div><p class="eyebrow">PANEL DE ADMINISTRACIÓN</p><h1>Catálogo de ejercicios</h1><p>Los ejercicios del catálogo se pueden añadir a las rutinas.</p></div><a class="button" href="{{ route('admin.exercises.create') }}">Añadir ejercicio <span aria-hidden="true">＋</span></a></div>
    @error('exercise')<p class="notice notice-error" role="alert">{{ $message }}</p>@enderror
    <div class="admin-exercise-list">
        @forelse ($exercises as $exercise)
            <article class="admin-exercise-row"><div><span class="tiny-label">{{ $exercise->muscle_group }} · {{ $exercise->equipment ?: 'Sin material' }}</span><h2>{{ $exercise->name }}</h2><p>{{ $exercise->instructions }}</p></div><div class="owner-actions"><a class="button button-outline button-small" href="{{ route('admin.exercises.edit', $exercise) }}">Editar</a><form method="POST" action="{{ route('admin.exercises.destroy', $exercise) }}" onsubmit="return confirm('¿Eliminar este ejercicio?')">@csrf @method('DELETE')<button class="delete-button" type="submit">Eliminar</button></form></div></article>
        @empty
            <div class="empty-panel"><h2>No hay ejercicios</h2><p>Añade el primero al catálogo.</p></div>
        @endforelse
    </div>
    <div class="pagination-wrap">{{ $exercises->links() }}</div>
</section>
@endsection