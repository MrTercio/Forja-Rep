@extends('layouts.app')

@section('title', 'Mi progreso')

@section('content')
<section class="dashboard container">
    <div class="dashboard-heading"><div><p class="eyebrow">TU ESPACIO DE ENTRENAMIENTO</p><h1>Hola, {{ $user->name }}.</h1><p>Una sesión cada vez. Mira cuánto has avanzado.</p></div><a class="button button-outline" href="{{ route('rankings') }}">Ver rankings <span aria-hidden="true">↗</span></a></div>

    <div class="dashboard-grid">
        <article class="dashboard-card xp-card"><div class="card-topline"><span>EXPERIENCIA TOTAL</span><span class="status-pill">ACTIVA</span></div><div class="big-number">{{ number_format($user->total_xp) }} <small>XP</small></div><div class="level-line"><span class="level-dot"></span><strong>{{ $level['name'] }}</strong><span class="muted">· Nivel de entrenamiento</span></div>@if ($level['next'])<div class="progress-track"><span style="width: {{ $level['progress'] }}%"></span></div><p class="progress-caption">{{ number_format($level['next'] - $user->total_xp) }} XP para el siguiente nivel</p>@else<p class="progress-caption">Has alcanzado el nivel más alto.</p>@endif</article>
        <article class="dashboard-card"><span class="tiny-label">ENTRENAMIENTOS COMPLETADOS</span><div class="stat-number">{{ $workoutCount }}</div><p class="muted">Cada sesión registrada suma experiencia.</p><a class="card-link" href="{{ route('workouts.index') }}">Ver historial <span aria-hidden="true">→</span></a></article>
        <article class="dashboard-card"><span class="tiny-label">RANKING GLOBAL</span><div class="stat-number">#{{ number_format($globalPosition) }}</div><a class="card-link" href="{{ route('rankings', ['scope' => 'global']) }}">Ver clasificación global <span aria-hidden="true">→</span></a></article>
        <article class="dashboard-card"><span class="tiny-label">RANKING DE {{ mb_strtoupper($countryName) }}</span><div class="stat-number">#{{ number_format($nationalPosition) }}</div><a class="card-link" href="{{ route('rankings', ['scope' => 'national', 'country' => $user->country_code]) }}">Ver clasificación nacional <span aria-hidden="true">→</span></a></article>
    </div>

    <div class="next-step"><div class="next-icon">✦</div><div><span class="tiny-label">SIGUIENTE PASO</span><h2>Prepara tu primera rutina</h2><p>Escoge una rutina, complétala y suma XP a tu perfil.</p></div><a class="button button-small" href="{{ route('routines.index') }}">Explorar rutinas <span aria-hidden="true">→</span></a></div>
</section>
@endsection