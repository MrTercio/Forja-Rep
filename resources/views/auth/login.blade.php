@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('content')
<section class="auth-section auth-section-compact container">
    <div class="auth-intro"><p class="eyebrow">QUÉ BUENO VERTE</p><h1>Vuelve a tu<br><span>progreso.</span></h1><p>Tus entrenamientos y tu experiencia te esperan.</p></div>
    <div class="auth-card">
        <div class="auth-card-heading"><span class="tiny-label">Forja Rep</span><h2>Iniciar sesión</h2><p>¿Primera vez aquí? <a href="{{ route('register') }}">Crea tu cuenta</a></p></div>
        <form method="POST" action="{{ route('login') }}" class="form-stack">
            @csrf
            <div class="field"><label for="email">Correo electrónico</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>@error('email')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div class="field"><div class="field-label-row"><label for="password">Contraseña</label><a class="small-link" href="{{ route('password.request') }}">¿La olvidaste?</a></div><input id="password" name="password" type="password" autocomplete="current-password" required></div>
            <label class="check-field"><input type="checkbox" name="remember" value="1"><span>Mantener la sesión iniciada</span></label>
            <button class="button button-full" type="submit">Entrar <span aria-hidden="true">→</span></button>
        </form>
    </div>
</section>
@endsection