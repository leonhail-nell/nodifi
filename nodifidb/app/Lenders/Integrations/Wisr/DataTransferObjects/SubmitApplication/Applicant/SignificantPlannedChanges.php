<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant;

use App\Models\Application\Person;
use Spatie\DataTransferObject\DataTransferObject;

final class SignificantPlannedChanges extends DataTransferObject
{
    public ?bool $expenseIncreaseLongTerm;

    public ?bool $expenseIncreaseShortTerm;

    public ?bool $hasSignificantPlannedChanges;

    public ?bool $incomeDecreaseLongTerm;

    public ?bool $incomeDecreaseShortTerm;

    public static function fromModel(Person $person): self
    {
        return new static([
            'expenseIncreaseLongTerm' => $person->lender_wisr_expense_increase_long_term,
            'expenseIncreaseShortTerm' => $person->lender_wisr_expense_increase_short_term,
            'hasSignificantPlannedChanges' => $person->lender_wisr_has_significant_plan,
            'incomeDecreaseLongTerm' => $person->lender_wisr_income_decrease_long_term,
            'incomeDecreaseShortTerm' => $person->lender_wisr_income_decrease_short_term,
        ]);
    }
}
