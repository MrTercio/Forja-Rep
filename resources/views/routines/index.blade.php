@extends('layouts.app')

@section('title', 'Rutinas')

@section('content')
<section class="rankings-page container">
    <div class="page-heading page-heading-row"><div><p class="eyebrow">ENCUENTRA TU SIGUIENTE RETO</p><h1>Rutinas</h1><p>Elige una rutina de la comunidad o crea una para tu entrenamiento.</p></div>@auth<a class="button" href="{{ route('routines.create') }}">Crear rutina <span aria-hidden="true">＋</span></a>@endauth</div>

    @if ($routines->isEmpty())
        <div class="empty-panel"><div class="next-icon">✦</div><h2>Aún no hay rutinas</h2><p>Cuando se añadan ejercicios al catálogo, podrás crear y compartir la primera rutina.</p>@auth<a class="button button-outline" href="{{ route('dashboard') }}">Volver a mi progreso</a>@endauth</div>
    @else
    <form method="GET" action="{{ route('routines.index') }}" class="field">
    <label for="location">Filtrar por lugar</label>

    <select id="location" name="location" onchange="this.form.submit()">
        <option value="">Todas las rutinas</option>
        <option value="home" @selected(request('location') === 'home')>
            Casa
        </option>
        <option value="gym" @selected(request('location') === 'gym')>
            Gimnasio
        </option>
    </select>

    <noscript>
        <button type="submit" class="button">Filtrar</button>
    </noscript>
</form>
        <div class="routine-grid">
            @foreach ($routines as $routine)
                <article class="routine-card">
                    <div class="routine-card-top"><span class="difficulty-pill difficulty-{{ $routine->difficulty }}">{{ ['beginner' => 'Principiante', 'intermediate' => 'Intermedio', 'advanced' => 'Avanzado'][$routine->difficulty] ?? $routine->difficulty }}</span>@if ($routine->is_template)<span class="tiny-label">Forja Rep</span>@endif</div>
                    <h2><a href="{{ route('routines.show', $routine) }}">{{ $routine->name }}</a></h2>
                    <p>{{ Illuminate\Support\Str::limit($routine->description ?: 'Una rutina lista para ayudarte a avanzar.', 120) }}</p>
                    <div class="routine-meta"><span>{{ $routine->exercises_count }} ejercicios</span><span>{{ $routine->user?->name ?? 'Rutina oficial' }}</span></div>
                    <a class="card-link" href="{{ route('routines.show', $routine) }}">Ver rutina <span aria-hidden="true">→</span></a>
                </article>
            @endforeach
        </div>
        <div class="pagination-wrap">{{ $routines->links() }}</div>
    @endif
</section>
@endsection