<?php

namespace App\Support;

use Illuminate\Database\QueryException;
use Illuminate\Encryption\MissingAppKeyException;
use PDOException;
use Throwable;

final class ProductionErrorReporter
{
    public static function report(Throwable $exception): void
    {
        error_log('GYMVERSE_DIAGNOSTIC '.json_encode(self::details($exception), JSON_UNESCAPED_SLASHES));
    }

    public static function details(Throwable $exception): array
    {
        $kind = 'application_error';
        $sqlState = null;
        $driverCode = null;
        $cause = $exception;

        for ($depth = 0; $cause !== null && $depth < 10; $depth++, $cause = $cause->getPrevious()) {
            if ($cause instanceof MissingAppKeyException) {
                $kind = 'application_key_missing';
            } elseif (str_contains($cause->getMessage(), 'Unsupported cipher or incorrect key length')) {
                $kind = 'application_key_invalid';
            }

            if ($cause instanceof QueryException || $cause instanceof PDOException) {
                $info = $cause->errorInfo ?? [];
                $raw = $cause->getMessage();
                $state = $info[0] ?? $cause->getCode();
                if (preg_match('/SQLSTATE\[([A-Z0-9]{5})\](?:\s*\[(\d+)\])?/', $raw, $matches)) {
                    $state = $matches[1];
                    if (isset($matches[2])) {
                        $driverCode = (int) $matches[2];
                    }
                }
                if (is_string($state) && preg_match('/^[A-Z0-9]{5}$/', $state)) {
                    $sqlState = $state;
                }
                if (isset($info[1]) && is_numeric($info[1])) {
                    $driverCode = (int) $info[1];
                } elseif ($driverCode === null && is_numeric($cause->getCode()) && (int) $cause->getCode() >= 1000) {
                    $driverCode = (int) $cause->getCode();
                }
                $message = strtolower((string) ($info[2] ?? $raw));
                $kind = match (true) {
                    $driverCode === 2026, str_contains($message, 'certificate'),
                    str_contains($message, 'ssl connection'), str_contains($message, 'tls handshake') => 'database_tls',
                    str_contains($message, 'getaddrinfo'), str_contains($message, 'php_network_getaddresses'),
                    str_contains($message, 'unknown mysql server host') => 'database_dns',
                    $driverCode === 1045, $sqlState === '28000', str_contains($message, 'access denied') => 'database_authentication',
                    $driverCode === 1049 => 'database_not_found',
                    $driverCode === 1146, $sqlState === '42S02' => 'database_table_missing',
                    in_array($driverCode, [2002, 2003, 2005], true) => 'database_connection',
                    default => 'database_error',
                };
            }
        }

        $class = get_class($exception);

        return [
            'kind' => $kind,
            'exception' => preg_match('/^[A-Za-z0-9_\\\\]+$/', $class) ? $class : 'unknown',
            'sqlstate' => $sqlState,
            'driver_code' => $driverCode,
            'file' => basename($exception->getFile()),
            'line' => $exception->getLine(),
        ];
    }
}
