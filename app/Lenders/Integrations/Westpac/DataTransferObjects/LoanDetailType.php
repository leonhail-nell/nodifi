<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Models\Application\Application;

final class LoanDetailType extends DataTransferObject
{
    public ?LoansType $loans;

    public ?RepresentationType $representation;

    public static function fromApplication(Application $application): self
    {
        return new self([
            'loans' => LoansType::fromApplication($application),
        ]);
    }
}
