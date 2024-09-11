<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Applications\TotalIncomesData;
use App\Data\Data;
use App\Models\Application\Person;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class MonthlyIncomeData extends Data
{
    public function __construct(
        public string $name,
        public TotalIncomesData $totalIncomesData,
    ) {}

    public static function fromPerson(Person $person): self
    {
        return new self(
            name: $person->display_name,
            totalIncomesData: TotalIncomesData::fromPerson($person),
        );
    }
}
