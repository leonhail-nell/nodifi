<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\FinancialDetails;

use App\Lenders\Integrations\Wisr\DataTransferObjects\Income as WisrIncome;
use App\Models\Application\Income;
use App\Models\Application\Person;
use Spatie\DataTransferObject\DataTransferObject;

final class NonTaxableIncome extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Wisr\DataTransferObjects\Income[] */
    public array $income;

    public static function fromModel(Person $person): self
    {
        return new static([
            'income' => $person->incomes
                ->filter->isCentrelink()
                ->map(fn (Income $income) => WisrIncome::fromModel($income))
                ->values()
                ->toArray(),
        ]);
    }
}
