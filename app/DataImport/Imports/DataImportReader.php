<?php

declare(strict_types=1);

namespace App\DataImport\Imports;

use App\DataImport\Contracts\ImportDataProvider;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

final class DataImportReader implements ImportDataProvider
{
    private ?Spreadsheet $spreadsheet = null;

    private ?string $csvDirectory = null;

    private function __construct(string $path)
    {
        if (is_dir($path)) {
            $this->csvDirectory = $path;
        } else {
            $this->spreadsheet = IOFactory::load($path);
        }
    }

    public static function fromFile(string $path): self
    {
        return new self($path);
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function individuals(): Collection
    {
        return $this->read('Individuals', 'individuals');
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function organisations(): Collection
    {
        return $this->read('Organisations', 'organisations');
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function applications(): Collection
    {
        return $this->read('Applications', 'applications');
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function people(): Collection
    {
        return $this->read('People', 'people');
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function businesses(): Collection
    {
        return $this->read('Businesses', 'businesses');
    }

    /**
     * @deprecated Use people() and businesses() instead
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function peopleAndBusinesses(): Collection
    {
        return $this->read('People & Businesses', 'people-and-businesses');
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function purchases(): Collection
    {
        return $this->read('Purchases', 'purchases');
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function read(string $sheetName, string $csvName): Collection
    {
        if ($this->csvDirectory !== null) {
            return $this->readCsv($csvName);
        }

        return $this->readSheet($sheetName);
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function readCsv(string $name): Collection
    {
        $path = $this->csvDirectory.DIRECTORY_SEPARATOR.$name.'.csv';

        if (! file_exists($path)) {
            return collect();
        }

        return CsvReader::fromFile($path)->rows();
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function readSheet(string $sheetName): Collection
    {
        $sheet = $this->spreadsheet?->getSheetByName($sheetName);

        if (! $sheet instanceof Worksheet) {
            return collect();
        }

        $data = $sheet->toArray(nullValue: null, calculateFormulas: false, formatData: false);

        if (count($data) < 2) {
            return collect();
        }

        $headers = array_map(fn ($header) => trim((string) $header), array_shift($data));

        return collect($data) // @phpstan-ignore return.type
            ->map(function (array $row) use ($headers): ?array {
                $mapped = array_combine($headers, array_pad($row, count($headers), null));

                if (empty(array_filter($mapped, fn ($value) => filled($value)))) {
                    return null;
                }

                return $mapped;
            })
            ->filter()
            ->values();
    }
}
