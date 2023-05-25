<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use Carbon\CarbonInterface;

final class LoanTermType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $paymentType;

    public ?int $length;

    public ?string $units;

    public ?CarbonInterface $date;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
