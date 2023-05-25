<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

final class ASType extends DataTransferObject
{
    public string $UniqueID;

    public ?Enum\YesNo $guarantor;

    public ?Enum\YesNo $guarantorSecurityProvided;

    public ?Enum\YesNo $guaranteeViaAllMonies;

    public ?Enum\YesNo $guaranteeHeldOffer;

    public ?string $guarantee;

    public ?CarbonInterface $dateOfAllMonies;

    public ?Money $limitOfAllMonies;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
