<?php

declare(strict_types=1);

namespace App\DataImport\Concerns;

use Carbon\Carbon;

trait ExtractsRowValues
{
    /**
     * Extract a trimmed string from a row, or null if blank.
     *
     * @param  array<string, mixed>  $row
     */
    protected static function string(array $row, string $key): ?string
    {
        $value = $row[$key] ?? null;

        return filled($value) ? trim((string) $value) : null;
    }

    /**
     * Extract a float from a row, or null if blank.
     *
     * @param  array<string, mixed>  $row
     */
    protected static function float(array $row, string $key): ?float
    {
        $value = $row[$key] ?? null;

        return filled($value) ? (float) $value : null;
    }

    /**
     * Extract an integer from a row, or null if blank.
     *
     * @param  array<string, mixed>  $row
     */
    protected static function int(array $row, string $key): ?int
    {
        $value = $row[$key] ?? null;

        return filled($value) ? (int) $value : null;
    }

    /**
     * Extract a date from a row, or null if blank.
     *
     * @param  array<string, mixed>  $row
     */
    protected static function date(array $row, string $key): ?Carbon
    {
        $value = $row[$key] ?? null;

        return filled($value) ? Carbon::parse($value) : null;
    }

    /**
     * Extract a boolean from a row.
     *
     * @param  array<string, mixed>  $row
     */
    protected static function boolean(array $row, string $key): bool
    {
        $value = $row[$key] ?? null;

        if (is_bool($value)) {
            return $value;
        }

        return in_array(strtolower(trim((string) $value)), ['yes', 'true', '1'], strict: true);
    }

    /**
     * Extract an external_reference from a value that may be a display label.
     * Accepts both "REF-123" and "Some Name (REF-123)".
     */
    protected static function extractReference(mixed $value): string
    {
        $value = trim((string) ($value ?? ''));

        if (preg_match('/.*\(([^)]+)\)\s*$/', $value, $matches)) {
            return $matches[1];
        }

        return $value;
    }
}
