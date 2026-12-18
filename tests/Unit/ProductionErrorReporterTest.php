<?php

namespace Tests\Unit;

use App\Support\ProductionErrorReporter;
use PDOException;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class ProductionErrorReporterTest extends TestCase
{
    public function test_it_classifies_database_errors_without_exposing_messages(): void
    {
        $error = new PDOException('password=private-value');
        $error->errorInfo = ['42S02', 1146, 'private query'];

        $details = ProductionErrorReporter::details($error);

        self::assertSame('database_table_missing', $details['kind']);
        self::assertSame('42S02', $details['sqlstate']);
        self::assertSame(1146, $details['driver_code']);
        self::assertStringNotContainsString('private', json_encode($details));
    }

    public function test_it_classifies_invalid_encryption_keys(): void
    {
        $details = ProductionErrorReporter::details(new RuntimeException('Unsupported cipher or incorrect key length.'));

        self::assertSame('application_key_invalid', $details['kind']);
    }
}