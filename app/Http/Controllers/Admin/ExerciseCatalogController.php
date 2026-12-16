<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ExerciseCatalogController extends Controller
{
    public function index(): View
    {
        return view('admin.exercises.index', [
            'exercises' => Exercise::orderBy('muscle_group')->orderBy('name')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.exercises.form', ['exercise' => new Exercise()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Exercise::create($this->validatedExercise($request));

        return redirect()->route('admin.exercises.index')->with('status', 'Ejercicio añadido al catálogo.');
    }

    public function edit(Exercise $exercise): View
    {
        return view('admin.exercises.form', ['exercise' => $exercise]);
    }

    public function update(Request $request, Exercise $exercise): RedirectResponse
    {
        $exercise->update($this->validatedExercise($request, $exercise));

        return redirect()->route('admin.exercises.index')->with('status', 'Ejercicio actualizado.');
    }

    public function destroy(Exercise $exercise): RedirectResponse
    {
        if ($exercise->routines()->exists()) {
            return back()->withErrors(['exercise' => 'No se puede eliminar: el ejercicio forma parte de una o más rutinas.']);
        }

        $exercise->delete();

        return redirect()->route('admin.exercises.index')->with('status', 'Ejercicio eliminado del catálogo.');
    }

    /** @return array{name: string, muscle_group: string, equipment: ?string, instructions: ?string} */
    private function validatedExercise(Request $request, ?Exercise $exercise = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('exercises', 'name')->ignore($exercise?->id)],
            'muscle_group' => ['required', 'string', 'max:60'],
            'equipment' => ['nullable', 'string', 'max:100'],
            'instructions' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}