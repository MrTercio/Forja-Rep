@extends('layouts.app')

@section('title', 'Entrena. Progresa. Sube de nivel')

@section('content')
<section class="hero container">
    <div class="hero-copy">
        <p class="eyebrow"><span class="pulse-dot"></span> TU ESPACIO PARA PROGRESAR</p>
        <h1>Entrena hoy.<br><span>Supérate mañana.</span></h1>
        <p class="hero-text">Organiza tus rutinas, registra cada sesión y convierte tu constancia en experiencia. En casa o en el gimnasio, tu progreso cuenta.</p>
        <div class="hero-actions">
            <a class="button" href="{{ route('register') }}">Regístrate <span aria-hidden="true">↗</span></a>
            <a class="text-link" href="{{ route('rankings') }}">Explorar rankings <span aria-hidden="true">→</span></a>
        </div>
        <div class="hero-note"><span class="note-icon">✓</span> Tu ritmo. Tus objetivos. Tu progreso.</div>
    </div>

    <div class="hero-visual" aria-label="Vista previa del progreso en Forja Rep">
        <div class="orbit orbit-one"></div><div class="orbit orbit-two"></div>
        <div class="progress-card">
            <div class="card-topline"><span>PROGRESO PERSONAL</span><span class="live-dot"></span></div>
            <div class="level-row"><div><span class="tiny-label">NIVEL ACTUAL</span><h2>Principiante</h2></div><div class="level-emblem">01</div></div>
            <div class="xp-row"><span>Experiencia</span><strong>0 <small>XP</small></strong></div>
            <div class="progress-track"><span style="width: 8%"></span></div>
            <div class="progress-caption"><span>Primeros pasos</span><span>Bronce · 500 XP</span></div>
            <div class="card-divider"></div>
            <div class="mini-stat-row"><div><span class="tiny-label">RANKING</span><strong>Global y nacional</strong></div><span class="arrow-badge">↗</span></div>
        </div>
        <div class="floating-tag"><span class="tag-star">✦</span> Cada sesión suma</div>
        <div class="visual-caption">CONSTANCIA > PERFECCIÓN</div>
    </div>
</section>

<section class="feature-strip">
    <div class="container features">
        <article class="feature"><span class="feature-number">01</span><div><h2>Entrena a tu manera</h2><p>Rutinas para el gimnasio y para casa, adaptadas a tu nivel.</p></div></article>
        <article class="feature"><span class="feature-number">02</span><div><h2>Registra cada avance</h2><p>Guarda tus sesiones y observa cómo crece tu experiencia.</p></div></article>
        <article class="feature"><span class="feature-number">03</span><div><h2>Compite con respeto</h2><p>Consulta clasificaciones nacionales y globales.</p></div></article>
    </div>
</section>

<section class="closing-cta container">
    <div><p class="eyebrow">TU SIGUIENTE PASO EMPIEZA AQUÍ</p><h2>Haz que cada sesión cuente.</h2></div>
    <a class="button button-outline" href="{{ route('register') }}">Crear mi cuenta <span aria-hidden="true">→</span></a>
</section>
@endsection