<?php

declare(strict_types=1);

namespace App\DataImport\Imports;

use Illuminate\Support\Collection;
use League\Csv\Reader;

final class CsvReader
{
    /**
     * @var Collection<int, array<string, mixed>>
     */
    private Collection $rows;

    private function __construct(string $filePath)
    {
        $this->rows = $this->read($filePath);
    }

    public static function fromFile(string $filePath): self
    {
        return new self($filePath);
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function rows(): Collection
    {
        return $this->rows;
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function read(string $filePath): Collection
    {
        $csv = Reader::from($filePath);
        $csv->setHeaderOffset(0);

        // Strip BOM from headers (common in Excel-exported CSVs)
        $headers = array_map(
            fn (string $header): string => trim((string) preg_replace('/^\x{FEFF}/u', '', $header)),
            $csv->getHeader(),
        );

        /** @var Collection<int, array<string, mixed>> */
        $rows = collect();

        foreach ($csv->getRecords($headers) as $record) {
            $mapped = array_map(fn (string $value): string => trim($value), $record);

            // Skip completely empty rows
            if (empty(array_filter($mapped, fn (string $value): bool => filled($value)))) {
                continue;
            }

            $rows->push($mapped);
        }

        return $rows;
    }
}
