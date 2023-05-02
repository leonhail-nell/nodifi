<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\Enum\Consumer\InsuranceType;
use App\Nodifi\Money\Money;
use Carbon\Carbon;

final class Insurance extends DataTransferObject
{
    public ?string $description;

    public ?int $insurerId;

    public ?string $policyNumber;

    public ?Money $premiumAmount;

    public ?Carbon $startDate;

    public ?int $termInMonths;

    public ?InsuranceType $type;

    public function toArray(): array
    {
        return array_merge(array_of_strings(parent::toArray(), except: [
            'insurerId',
            'premiumAmount',
        ]), [
            'insurerId' => $this->insurerId ?: 0,
            'premiumAmount' => $this->premiumAmount->toFloat(),
            'startDate' => $this->startDate?->toDateString() ?: '',
        ]);
    }
}
