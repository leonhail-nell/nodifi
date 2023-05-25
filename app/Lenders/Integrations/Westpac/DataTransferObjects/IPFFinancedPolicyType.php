<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

final class IPFFinancedPolicyType extends DataTransferObject
{
    public string $UniqueID;

    public ?string $classificationCode;

    public ?string $classification;

    public ?CarbonInterface $commencementDate;

    public ?DrawDownsType $drawDowns;

    public ?CarbonInterface $expiryDate;

    public ?Enum\YesNo $fullAmount;

    public ?int $numberOfUpfrontPayments;

    public ?OwnershipType $ownership;

    public ?string $policy;

    public ?Money $premiumAmount;

    public ?Enum\YesNo $previouslyFunded;

    public ?string $transactionType;

    public ?Money $value;

    public ?Money $valueOfPriorPremium;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
