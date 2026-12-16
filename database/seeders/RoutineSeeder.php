<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoutineSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $routines = [
            [
                'name' => 'Circuito de inicio en casa',
                'description' => 'Una sesión sencilla de cuerpo completo, pensada para empezar sin material.',
                'difficulty' => 'beginner',
                'location' => 'home',
                'exercises' => ['Sentadilla con peso corporal', 'Flexiones', 'Puente de glúteos', 'Plancha'],
            ],
            [
                'name' => 'Fuerza básica',
                'description' => 'Entrenamiento de gimnasio con máquinas y mancuernas para piernas, pecho y espalda.',
                'difficulty' => 'intermediate',
                'location' => 'gym',
                'exercises' => ['Prensa de piernas', 'Press de pecho con mancuernas', 'Jalón al pecho', 'Remo con mancuerna'],
            ],
            [
                'name' => 'Core y movilidad',
                'description' => 'Una rutina corta en casa para activar el core y moverse con control, sin material.',
                'difficulty' => 'beginner',
                'location' => 'home',
                'exercises' => ['Dead bug', 'Bird dog', 'Plancha lateral'],
            ],
            [
                'name' => 'Piernas en gimnasio',
                'description' => 'Sesión de piernas con máquinas y mancuernas.',
                'difficulty' => 'intermediate',
                'location' => 'gym',
                'exercises' => ['Prensa de piernas', 'Extensión de piernas en máquina', 'Peso muerto rumano con mancuernas'],
            ],
        ];

        foreach ($routines as $definition) {
            $routineId = DB::table('routines')
                ->whereNull('user_id')
                ->where('is_template', true)
                ->where('name', $definition['name'])
                ->value('id');

            $values = [
                'description' => $definition['description'],
                'difficulty' => $definition['difficulty'],
                'location' => $definition['location'],
                'is_public' => true,
                'is_template' => true,
                'updated_at' => $now,
            ];

            if ($routineId) {
                DB::table('routines')->where('id', $routineId)->update($values);
            } else {
                $routineId = DB::table('routines')->insertGetId($values + [
                    'user_id' => null,
                    'name' => $definition['name'],
                    'created_at' => $now,
                ]);
            }

            $exerciseIds = [];
            foreach ($definition['exercises'] as $position => $exerciseName) {
                $exerciseId = DB::table('exercises')->where('name', $exerciseName)->value('id');
                if (! $exerciseId) {
                    throw new \RuntimeException("Ejercicio no encontrado: {$exerciseName}. Ejecuta ExerciseSeeder primero.");
                }
                $exerciseIds[] = $exerciseId;
                DB::table('routine_exercise')->upsert([[
                    'routine_id' => $routineId,
                    'exercise_id' => $exerciseId,
                    'sets' => 3,
                    'reps' => in_array($exerciseName, ['Plancha', 'Plancha lateral'], true) ? '20-30 segundos' : '8-12',
                    'rest_seconds' => 60,
                    'position' => $position,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]], ['routine_id', 'exercise_id'], ['sets', 'reps', 'rest_seconds', 'position', 'updated_at']);
            }
            DB::table('routine_exercise')->where('routine_id', $routineId)
                ->whereNotIn('exercise_id', $exerciseIds)->delete();
        }
    }
}
