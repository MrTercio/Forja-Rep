<?php

namespace App\Support;

final class RankLevel
{
    /** @return array{name: string, minimum: int, next: ?int, progress: int} */
    public static function fromExperience(int $experience): array
    {
        $levels = [
            ['name' => 'Principiante', 'minimum' => 0, 'next' => 500],
            ['name' => 'Bronce', 'minimum' => 500, 'next' => 1500],
            ['name' => 'Plata', 'minimum' => 1500, 'next' => 3500],
            ['name' => 'Oro', 'minimum' => 3500, 'next' => 7000],
            ['name' => 'Diamante', 'minimum' => 7000, 'next' => null],
        ];

        foreach ($levels as $level) {
            if ($level['next'] === null || $experience < $level['next']) {
                $progress = $level['next'] === null
                    ? 100
                    : (int) floor((($experience - $level['minimum']) / ($level['next'] - $level['minimum'])) * 100);

                return $level + ['progress' => max(0, min(100, $progress))];
            }
        }

        return $levels[count($levels) - 1] + ['progress' => 100];
    }
}