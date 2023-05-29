<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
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

    public ?YesNo $fullAmount;

    public ?int $numberOfUpfrontPayments;

    public ?OwnershipType $ownership;

    public ?string $policy;

    public ?Money $premiumAmount;

    public ?YesNo $previouslyFunded;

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
