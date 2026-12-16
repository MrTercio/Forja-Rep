<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExerciseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $exercises = [
            ['name' => 'Sentadilla con peso corporal', 'muscle_group' => 'Piernas', 'equipment' => 'Sin material', 'instructions' => 'Mantén la espalda neutra y baja hasta una profundidad cómoda.'],
            ['name' => 'Flexiones', 'muscle_group' => 'Pecho y brazos', 'equipment' => 'Sin material', 'instructions' => 'Mantén el cuerpo alineado y adapta la altura de apoyo a tu nivel.'],
            ['name' => 'Puente de glúteos', 'muscle_group' => 'Glúteos', 'equipment' => 'Sin material', 'instructions' => 'Eleva la cadera con control y evita arquear la zona lumbar.'],
            ['name' => 'Plancha', 'muscle_group' => 'Core', 'equipment' => 'Sin material', 'instructions' => 'Mantén el abdomen activo y el cuerpo alineado.'],
            ['name' => 'Zancadas alternas', 'muscle_group' => 'Piernas', 'equipment' => 'Sin material', 'instructions' => 'Da un paso controlado y mantén la rodilla alineada con el pie.'],
            ['name' => 'Remo con mancuerna', 'muscle_group' => 'Espalda', 'equipment' => 'Mancuernas', 'instructions' => 'Lleva el codo hacia atrás sin girar el tronco.'],
            ['name' => 'Dead bug', 'muscle_group' => 'Core', 'equipment' => 'Sin material', 'instructions' => 'Tumbado boca arriba, extiende un brazo y la pierna contraria sin despegar la zona lumbar del suelo.'],
            ['name' => 'Bird dog', 'muscle_group' => 'Core y espalda', 'equipment' => 'Sin material', 'instructions' => 'A cuatro apoyos, extiende un brazo y la pierna contraria manteniendo la pelvis estable.'],
            ['name' => 'Plancha lateral', 'muscle_group' => 'Core', 'equipment' => 'Sin material', 'instructions' => 'Apoya el antebrazo y eleva la cadera. Puedes apoyar las rodillas para facilitar el ejercicio.'],
            ['name' => 'Prensa de piernas', 'muscle_group' => 'Piernas', 'equipment' => 'Máquina', 'instructions' => 'Ajusta el asiento y empuja la plataforma con control sin bloquear las rodillas.'],
            ['name' => 'Press de pecho con mancuernas', 'muscle_group' => 'Pecho y brazos', 'equipment' => 'Mancuernas y banco', 'instructions' => 'En un banco estable, baja las mancuernas con control y empuja hacia arriba.'],
            ['name' => 'Jalón al pecho', 'muscle_group' => 'Espalda', 'equipment' => 'Polea', 'instructions' => 'Tira de la barra hacia la parte alta del pecho sin balancear el tronco.'],
            ['name' => 'Curl de bíceps con mancuernas', 'muscle_group' => 'Brazos', 'equipment' => 'Mancuernas', 'instructions' => 'Flexiona los codos sin balancear el cuerpo y baja despacio.'],
            ['name' => 'Extensión de piernas en máquina', 'muscle_group' => 'Piernas', 'equipment' => 'Máquina', 'instructions' => 'Ajusta el eje de la máquina a las rodillas y eleva las piernas de forma controlada.'],
            ['name' => 'Peso muerto rumano con mancuernas', 'muscle_group' => 'Glúteos y piernas', 'equipment' => 'Mancuernas', 'instructions' => 'Lleva la cadera hacia atrás con las rodillas ligeramente flexionadas y la espalda neutra.'],
        ];

        foreach ($exercises as $exercise) {
            DB::table('exercises')->updateOrInsert(
                ['name' => $exercise['name']],
                $exercise + ['created_at' => $now, 'updated_at' => $now]
            );
        }
    }
}
