<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use App\Models\Routine;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RoutinesController extends Controller
{
    public function index(Request $request): View
    {
        $location = $request->query('location');
        $routines = Routine::query()
            ->with('user:id,name')
            ->withCount('exercises')
            ->where(function (Builder $query) use ($request, $location): void {
                $query->where('is_public', true);
                if ($request->user()) {
                    $query->orWhere('user_id', $request->user()->id);
                }
            })
            ->when(in_array($location, ['home', 'gym'], true), function (Builder $query) use ($location) {
    $query->whereIn('location', [$location, 'both']);
            })
            ->orderByDesc('is_template')
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        return view('routines.index', ['routines' => $routines]);
    }

    public function create(): View
    {
        return view('routines.form', [
            'routine' => new Routine(),
            'exercises' => Exercise::orderBy('muscle_group')->orderBy('name')->get(),
            'selectedExercises' => [],
            'exerciseSettings' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedRoutine($request);
        $routine = $request->user()->routines()->create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'difficulty' => $validated['difficulty'],
            'location' => $validated['location'],
            'is_public' => $request->boolean('is_public'),
        ]);

        $this->syncExercises($routine, $validated['exercises'], $validated['settings']);

        return redirect()->route('routines.show', $routine)->with('status', 'Rutina creada. ¡Ya puedes entrenar!');
    }

    public function show(Request $request, Routine $routine): View
    {
        abort_unless($routine->is_public || (int) $routine->user_id === (int) $request->user()?->id, 404);
        $routine->load(['user:id,name', 'exercises']);

        return view('routines.show', ['routine' => $routine]);
    }

    public function edit(Request $request, Routine $routine): View
    {
        $this->ensureOwner($routine, (int) $request->user()->id);
        $routine->load('exercises');

        $exerciseSettings = $routine->exercises->mapWithKeys(fn (Exercise $exercise): array => [
            $exercise->id => [
                'sets' => (int) $exercise->pivot->sets,
                'reps' => $exercise->pivot->reps,
                'rest_seconds' => (int) $exercise->pivot->rest_seconds,
            ],
        ])->all();

        return view('routines.form', [
            'routine' => $routine,
            'exercises' => Exercise::orderBy('muscle_group')->orderBy('name')->get(),
            'selectedExercises' => $routine->exercises->pluck('id')->all(),
            'exerciseSettings' => $exerciseSettings,
        ]);
    }

    public function update(Request $request, Routine $routine): RedirectResponse
    {
        $this->ensureOwner($routine, (int) $request->user()->id);
        $validated = $this->validatedRoutine($request);
        $routine->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'difficulty' => $validated['difficulty'],
            'location' => $validated['location'],
            'is_public' => $request->boolean('is_public'),
        ]);
        $this->syncExercises($routine, $validated['exercises'], $validated['settings']);

        return redirect()->route('routines.show', $routine)->with('status', 'Cambios guardados.');
    }

    public function destroy(Request $request, Routine $routine): RedirectResponse
    {
        $this->ensureOwner($routine, (int) $request->user()->id);
        $routine->delete();

        return redirect()->route('routines.index')->with('status', 'Rutina eliminada.');
    }

    public function complete(Request $request, Routine $routine): RedirectResponse
    {
        abort_unless($routine->is_public || (int) $routine->user_id === (int) $request->user()->id, 404);
        $validated = $request->validate([
            'duration_minutes' => ['required', 'integer', 'min:5', 'max:240'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);
        $exerciseCount = $routine->exercises()->count();
        abort_if($exerciseCount === 0, 422, 'Esta rutina todavía no tiene ejercicios.');

        $todayCount = $request->user()->workoutSessions()->whereDate('completed_at', today())->count();
        if ($todayCount >= 5) {
            return back()->withErrors(['duration_minutes' => 'Has alcanzado el máximo de cinco sesiones registradas hoy.']);
        }

        $xp = min(100, 30 + (10 * $exerciseCount));
        DB::transaction(function () use ($request, $routine, $validated, $xp): void {
            $user = User::query()->lockForUpdate()->findOrFail($request->user()->id);
            $user->workoutSessions()->create([
                'routine_id' => $routine->id,
                'completed_at' => now(),
                'duration_minutes' => $validated['duration_minutes'],
                'xp_earned' => $xp,
                'notes' => $validated['notes'] ?? null,
            ]);
            $user->increment('total_xp', $xp);
        });

        return redirect()->route('dashboard')->with('status', "Entrenamiento registrado: +{$xp} XP.");
    }

    /** @return array{name: string, description?: ?string, difficulty: string, exercises: list<int>, settings: array} */
    private function validatedRoutine(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'difficulty' => ['required', 'in:beginner,intermediate,advanced'],
            'location' => ['required', 'in:home,gym,both'],
            'exercises' => ['required', 'array', 'min:1', 'max:12'],
            'exercises.*' => ['required', 'integer', 'distinct', 'exists:exercises,id'],
            'settings' => ['required', 'array'],
            'settings.*' => ['required', 'array'],
            'settings.*.sets' => ['required', 'integer', 'min:1', 'max:10'],
            'settings.*.reps' => ['required', 'string', 'max:30'],
            'settings.*.rest_seconds' => ['required', 'integer', 'min:0', 'max:600'],
            'is_public' => ['nullable', 'boolean'],
        ]);
    }

    /** @param list<int> $exerciseIds */
    private function syncExercises(Routine $routine, array $exerciseIds, array $settings): void
    {
        $pivot = [];
        foreach (array_values($exerciseIds) as $position => $exerciseId) {
            $exerciseSettings = $settings[$exerciseId] ?? [
                'sets' => 3,
                'reps' => '8-12',
                'rest_seconds' => 60,
            ];
            $pivot[$exerciseId] = [
                'sets' => (int) $exerciseSettings['sets'],
                'reps' => trim($exerciseSettings['reps']),
                'rest_seconds' => (int) $exerciseSettings['rest_seconds'],
                'position' => $position,
            ];
        }
        $routine->exercises()->sync($pivot);
    }

    private function ensureOwner(Routine $routine, int $userId): void
    {
        abort_unless((int) $routine->user_id === $userId && ! $routine->is_template, 403);
    }
}