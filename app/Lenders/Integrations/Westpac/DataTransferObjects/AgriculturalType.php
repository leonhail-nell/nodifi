<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use Carbon\CarbonInterface;

final class AgriculturalType extends FinancedGoodType
{
    public ?string $assetCondition;

    public ?int $engineHoursTotal;

    public ?string $engineNumber;

    public ?string $registration;

    public ?CarbonInterface $registrationExpiryDate;

    public ?string $servicingHistory;

    public ?Enum\Agricultural\SubFinancedGoodType $subFinancedGoodType;
}
