<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\CountryList;
use App\Support\RankLevel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $experience = (int) $user->total_xp;

        return view('dashboard', [
            'user' => $user,
            'level' => RankLevel::fromExperience($experience),
            'workoutCount' => $user->workoutSessions()->count(),
            'globalPosition' => User::where('total_xp', '>', $experience)->count() + 1,
            'nationalPosition' => User::where('country_code', $user->country_code)
                ->where('total_xp', '>', $experience)
                ->count() + 1,
            'countryName' => CountryList::name($user->country_code),
        ]);
    }
}