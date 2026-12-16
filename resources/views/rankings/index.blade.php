@extends('layouts.app')

@section('title', 'Rankings')

@section('content')
<section class="rankings-page container">
    <div class="page-heading"><p class="eyebrow">PROGRESO QUE SE COMPARTE</p><h1>Rankings</h1><p>La experiencia se gana entrenando. Consulta quién lidera la comunidad.</p></div>
    <div class="ranking-controls">
        <div class="ranking-tabs" role="group" aria-label="Tipo de ranking">
            <a class="tab {{ $scope === 'global' ? 'active' : '' }}" href="{{ route('rankings', ['scope' => 'global']) }}" @if ($scope === 'global') aria-current="page" @endif>Global</a>
            <a class="tab {{ $scope === 'national' ? 'active' : '' }}" href="{{ route('rankings', ['scope' => 'national', 'country' => $countryCode]) }}" @if ($scope === 'national') aria-current="page" @endif>Nacional</a>
        </div>
        @if ($scope === 'national')
            <form method="GET" action="{{ route('rankings') }}" class="country-filter">
                <input type="hidden" name="scope" value="national">
                <label class="sr-only" for="country">País</label>
                <select id="country" name="country" onchange="this.form.submit()">@foreach ($countries as $code => $country)<option value="{{ $code }}" @selected($countryCode === $code)>{{ $country }}</option>@endforeach</select>
                <noscript><button class="button button-small" type="submit">Ver</button></noscript>
            </form>
        @endif
    </div>

    <div class="ranking-table-wrap">
        <table class="ranking-table">
            <caption class="sr-only">Clasificación {{ $scope === 'global' ? 'global' : 'nacional de '.($countries[$countryCode] ?? $countryCode) }}</caption>
            <thead><tr><th scope="col">PUESTO</th><th scope="col">ATLETA</th><th scope="col">PAÍS</th><th scope="col">NIVEL</th><th scope="col" class="numeric">EXPERIENCIA</th></tr></thead>
            <tbody>
                @forelse ($users as $user)
                    @php($position = $users->firstItem() + $loop->index)
                    <tr><td><span class="rank-position {{ $position <= 3 ? 'top-rank' : '' }}">{{ str_pad((string) $position, 2, '0', STR_PAD_LEFT) }}</span></td><td><span class="athlete-name">{{ $user->name }}</span></td><td>{{ $countries[$user->country_code] ?? $user->country_code }}</td><td><span class="rank-badge">{{ \App\Support\RankLevel::fromExperience((int) $user->total_xp)['name'] }}</span></td><td class="numeric"><strong>{{ number_format($user->total_xp) }}</strong> <span class="muted">XP</span></td></tr>
                @empty
                    <tr><td colspan="5" class="empty-state">Aún no hay atletas en esta clasificación. ¡Puedes ser el primero!</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrap">{{ $users->links() }}</div>
    <p class="ranking-footnote">La clasificación se calcula con la experiencia registrada en la aplicación.</p>
</section>
@endsection