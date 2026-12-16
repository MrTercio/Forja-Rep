@extends('layouts.app')

@section('title', 'Recuperar contraseña')

@section('content')
<section class="auth-section auth-section-compact container">
    <div class="auth-intro"><p class="eyebrow">RECUPERAR ACCESO</p><h1>Recupera tu<br><span>cuenta.</span></h1><p>Te enviaremos un enlace de un solo uso para elegir una contraseña nueva.</p></div>
    <div class="auth-card">
        <div class="auth-card-heading"><span class="tiny-label">¿OLVIDASTE TU CONTRASEÑA?</span><h2>Restablecer acceso</h2><p>Introduce el correo asociado a tu cuenta.</p></div>
        @if (session('reset_error'))
            <p class="field-error" role="alert">{{ session('reset_error') }}</p>
        @endif
        <form method="POST" action="{{ route('password.email') }}" class="form-stack">
            @csrf
            <div class="field"><label for="email">Correo electrónico</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>@error('email')<p class="field-error">{{ $message }}</p>@enderror</div>
            <button class="button button-full" type="submit">Enviar enlace <span aria-hidden="true">→</span></button>
        </form>
        <p class="privacy-note"><a href="{{ route('login') }}">Volver al inicio de sesión</a></p>
    </div>
</section>
@endsection