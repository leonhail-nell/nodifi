<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Models\Application\Loan;
use Carbon\CarbonInterface;

final class LoanTermType extends DataTransferObject
{
    public ?string $paymentType;

    public ?int $length;

    public ?string $units;

    public ?CarbonInterface $date;

    public static function fromLoan(Loan $loan): self
    {
        return new self([
            'length' => $loan->lender_submission_fields->termMonths,
        ]);
    }

    public function toArray(): array
    {
        return array_filter(array_of_strings(parent::toArray()));
    }
}
