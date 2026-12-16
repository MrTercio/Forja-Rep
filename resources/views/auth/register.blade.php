@extends('layouts.app')

@section('title', 'Crear cuenta')

@section('content')
<section class="auth-section container">
    <div class="auth-intro"><p class="eyebrow">PRIMER PASO</p><h1>Tu progreso<br><span>empieza aquí.</span></h1><p>Crea tu cuenta para guardar tus entrenamientos y sumar experiencia en Forja Rep.</p></div>
    <div class="auth-card">
        <div class="auth-card-heading"><span class="tiny-label">ÚNETE A Forja Rep</span><h2>Crear cuenta</h2><p>¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a></p></div>
        <form method="POST" action="{{ route('register') }}" class="form-stack">
            @csrf
            <div class="field"><label for="name">Nombre público</label><input id="name" name="name" type="text" value="{{ old('name') }}" maxlength="40" autocomplete="name" required autofocus>@error('name')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div class="field"><label for="email">Correo electrónico</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>@error('email')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div class="field"><label for="country_code">País para tu ranking nacional</label><select id="country_code" name="country_code" required>@foreach ($countries as $code => $country)<option value="{{ $code }}" @selected(old('country_code', 'ES') === $code)>{{ $country }}</option>@endforeach</select>@error('country_code')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div class="field"><label for="password">Contraseña</label><input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required>@error('password')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div class="field"><label for="password_confirmation">Repite la contraseña</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required></div>
            <button class="button button-full" type="submit">Crear cuenta <span aria-hidden="true">→</span></button>
        </form>
        <p class="privacy-note">Tu país se usa para filtrar el ranking nacional. Tu contraseña se almacena de forma segura.</p>
    </div>
</section>
@endsection