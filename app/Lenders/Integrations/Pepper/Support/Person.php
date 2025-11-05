<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Support;

use App\Models\Application as Models;
use App\Nodifi\Enum\Kinds;
use Illuminate\Support\Collection;

class Person
{
    public function __construct(private Models\Person $person) {}

    public function employments(): Collection
    {
        return $this
            ->person
            ->incomes
            ->filter->hasKind(
                Kinds\Income::PAYGEmployment(),
                Kinds\Income::selfEmployed(),
                Kinds\Income::noIncome(),
                Kinds\Income::agePension(),
                Kinds\Income::privatePension(),
            )
            ->values();
    }
}
