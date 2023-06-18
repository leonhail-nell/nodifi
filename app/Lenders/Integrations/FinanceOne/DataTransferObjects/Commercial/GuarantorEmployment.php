<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Commercial;

use App\Models\Application\Person;
use Spatie\DataTransferObject\DataTransferObject;

final class GuarantorEmployment extends DataTransferObject
{
    public int $duration;

    public static function fromPerson(Person $person): self
    {
        return new self([
            'duration' => $person->incomes->first->isCurrent()?->duration_in_months,
        ]);
    }
}
