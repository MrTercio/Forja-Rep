@extends('layouts.app')

@section('title', 'Historial de entrenamientos')

@section('content')
<section class="rankings-page container">
    <div class="page-heading page-heading-row"><div><p class="eyebrow">TU CONSTANCIA, SESIÓN A SESIÓN</p><h1>Historial</h1><p>Entrenamientos que has completado y experiencia conseguida.</p></div><a class="button button-outline" href="{{ route('routines.index') }}">Buscar rutinas <span aria-hidden="true">→</span></a></div>
    <div class="history-list">
        @forelse ($sessions as $session)
            <article class="history-row"><div class="history-date"><strong>{{ $session->completed_at->format('d') }}</strong><span>{{ $session->completed_at->format('d/m/Y') }}</span></div><div class="history-info"><h2>{{ $session->routine?->name ?? 'Entrenamiento libre' }}</h2><p>{{ $session->duration_minutes ? $session->duration_minutes.' min · ' : '' }}{{ $session->completed_at->format('H:i') }}</p>@if ($session->notes)<p class="history-note">{{ $session->notes }}</p>@endif</div><span class="xp-gained">+{{ $session->xp_earned }} XP</span></article>
        @empty
            <div class="empty-panel"><div class="next-icon">✦</div><h2>Aún no has registrado entrenamientos</h2><p>Elige una rutina, complétala y guarda tu primera sesión.</p><a class="button" href="{{ route('routines.index') }}">Explorar rutinas <span aria-hidden="true">→</span></a></div>
        @endforelse
    </div>
    <div class="pagination-wrap">{{ $sessions->links() }}</div>
</section>
@endsection