<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\CountryList;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaderboardController extends Controller
{
    public function index(Request $request): View
    {
        $scope = $request->query('scope') === 'national' ? 'national' : 'global';
        $countries = CountryList::options();
        $countryCode = strtoupper((string) $request->query('country', $request->user()?->country_code ?? 'ES'));

        if (! array_key_exists($countryCode, $countries)) {
            $countryCode = 'ES';
        }

        $users = User::query()
            ->select(['id', 'name', 'country_code', 'total_xp'])
            ->when($scope === 'national', fn ($query) => $query->where('country_code', $countryCode))
            ->orderByDesc('total_xp')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('rankings.index', [
            'users' => $users,
            'scope' => $scope,
            'countryCode' => $countryCode,
            'countries' => $countries,
        ]);
    }
}