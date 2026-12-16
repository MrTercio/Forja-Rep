<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkoutSessionController extends Controller
{
    public function index(Request $request): View
    {
        $sessions = $request->user()->workoutSessions()
            ->with('routine:id,name')
            ->latest('completed_at')
            ->paginate(15);

        return view('workouts.index', ['sessions' => $sessions]);
    }
}