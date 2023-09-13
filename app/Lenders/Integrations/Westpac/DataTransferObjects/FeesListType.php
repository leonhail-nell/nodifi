<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Models\Application\Loan;

final class FeesListType extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\FeesType[]|null */
    public ?array $fees;

    public static function fromLoan(Loan $loan): self
    {
        return new self([
            'fees' => [
                FeesType::establishmentFee($loan->actual_bank_fees),
            ],
        ]);
    }
}
