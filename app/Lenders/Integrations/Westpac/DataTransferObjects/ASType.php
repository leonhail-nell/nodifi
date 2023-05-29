<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

final class ASType extends DataTransferObject
{
    public string $UniqueID;

    public ?YesNo $guarantor;

    public ?YesNo $guarantorSecurityProvided;

    public ?YesNo $guaranteeViaAllMonies;

    public ?YesNo $guaranteeHeldOffer;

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
