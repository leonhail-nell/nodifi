<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\DataTransferObjects;

use App\Lenders\Integrations\Money3\Enum\InsuranceType;
use App\Nodifi\Money\Money;
use Spatie\DataTransferObject\DataTransferObject;

final class Insurance extends DataTransferObject
{
    public Money $amount;

    public ?int $durationInMonth;

    public ?InsuranceType $insuranceType;

    public ?string $note;
}
