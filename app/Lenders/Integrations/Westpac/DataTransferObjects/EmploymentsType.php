<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Models\Application\Income;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;

final class EmploymentsType extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\EmploymentType[]|null */
    public ?array $employment;

    public static function fromPerson(Person $person): self
    {
        return new self([
            'employment' => $person->incomes
                ->filter(fn (Income $income) => in_array($income->kind_id, [
                    Kinds\Income::companyDirector(),
                    Kinds\Income::PAYGEmployment(),
                    Kinds\Income::selfEmployed(),
                ]))
                ->map(fn (Income $income) => EmploymentType::fromIncome($income))
                ->all(),
        ]);
    }
}
