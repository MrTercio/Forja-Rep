<?php

namespace App\Support;

final class CountryList
{
    /** @return array<string, string> */
    public static function options(): array
    {
        return [
            'AR' => 'Argentina', 'CL' => 'Chile', 'CO' => 'Colombia',
            'ES' => 'España', 'MX' => 'México', 'PE' => 'Perú',
            'US' => 'Estados Unidos', 'UY' => 'Uruguay', 'VE' => 'Venezuela',
        ];
    }

    public static function name(string $code): string
    {
        return self::options()[$code] ?? $code;
    }
}