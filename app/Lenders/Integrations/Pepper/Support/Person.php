<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Support;

use App\Lenders\Integrations\Pepper\Enum\Consumer\EmploymentType;
use App\Models\Application as Models;
use Illuminate\Support\Collection;

class Person
{
    public function __construct(private Models\Person $person) {}

    public function employments(): Collection
    {
        return $this
            ->person
            ->incomes
            ->filter(fn ($income) => filled(EmploymentType::fromIncome($income)))
            ->values();
    }

    public function requiresRetirementDisclaimer(): bool
    {
        return $this->person->date_of_birth?->age >= 65;
    }
}
