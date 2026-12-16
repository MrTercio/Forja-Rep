<?php

namespace App\Support;

class EmailAddress
{
    public static function normalize(string $email): string
    {
        return mb_strtolower(trim($email), 'UTF-8');
    }
}
