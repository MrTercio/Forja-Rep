@extends('layouts.app')

@section('title', 'Elegir nueva contraseña')

@section('content')
<section class="auth-section auth-section-compact container">
    <div class="auth-intro"><p class="eyebrow">ÚLTIMO PASO</p><h1>Elige una nueva<br><span>contraseña.</span></h1><p>Usa una contraseña única que no compartas con otros servicios.</p></div>
    <div class="auth-card">
        <div class="auth-card-heading"><span class="tiny-label">RESTABLECER CONTRASEÑA</span><h2>Nueva contraseña</h2></div>
        <form method="POST" action="{{ route('password.update') }}" class="form-stack">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="field"><label for="email">Correo electrónico</label><input id="email" name="email" type="email" value="{{ old('email', $email) }}" autocomplete="email" required>@error('email')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div class="field"><label for="password">Nueva contraseña</label><input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required>@error('password')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div class="field"><label for="password_confirmation">Repite la contraseña</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required></div>
            <button class="button button-full" type="submit">Guardar contraseña <span aria-hidden="true">→</span></button>
        </form>
    </div>
</section>
@endsection