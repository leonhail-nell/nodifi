<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Models\Application\Application;

final class LoansType extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\LoanType[]|null */
    public ?array $loan;

    public static function fromApplication(Application $application): self
    {
        return new self([
            'loan' => [
                LoanType::fromLoan($application->loan),
            ],
        ]);
    }
}
