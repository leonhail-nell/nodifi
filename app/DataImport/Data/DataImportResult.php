<?php

declare(strict_types=1);

namespace App\DataImport\Data;

final class DataImportResult
{
    public int $individualsCreated = 0;

    public int $organisationsCreated = 0;

    public int $applicationsCreated = 0;

    public int $peopleLinked = 0;

    public int $businessesLinked = 0;

    public int $purchasesCreated = 0;

    /** @var list<string> */
    public array $errors = [];

    /** @var list<string> */
    public array $warnings = [];

    public function addError(string $sheet, int $row, string $message): void
    {
        $this->errors[] = "[{$sheet} row {$row}] {$message}";
    }

    public function addWarning(string $sheet, int $row, string $message): void
    {
        $this->warnings[] = "[{$sheet} row {$row}] {$message}";
    }

    public function hasErrors(): bool
    {
        return count($this->errors) > 0;
    }

    public function summary(): string
    {
        return implode(', ', array_filter([
            $this->individualsCreated > 0 ? "{$this->individualsCreated} individuals" : null,
            $this->organisationsCreated > 0 ? "{$this->organisationsCreated} organisations" : null,
            $this->applicationsCreated > 0 ? "{$this->applicationsCreated} applications" : null,
            $this->peopleLinked > 0 ? "{$this->peopleLinked} people linked" : null,
            $this->businessesLinked > 0 ? "{$this->businessesLinked} businesses linked" : null,
            $this->purchasesCreated > 0 ? "{$this->purchasesCreated} purchases" : null,
        ]));
    }
}
