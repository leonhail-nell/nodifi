<?php

namespace App\Nodifi\Lixi\Resources;

use App\Nodifi\Enum\Polar;
use App\Nodifi\Lixi\Enum\Frequency;
use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RentalIncome extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?float $netRentalAmount;

    public ?float $rentalAmount;

    public ?Frequency $netRentalAmountFrequency;

    public ?Frequency $frequency;

    public ?Polar $evidenceOfTenancy;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'evidenceOfTenancy' => Polar::tryFrom(data_get($parameters, 'evidenceOfTenancy')),
            'frequency' => Frequency::tryFrom(data_get($parameters, 'frequency')),
            'netRentalAmountFrequency' => Frequency::tryFrom(data_get($parameters, 'netRentalAmountFrequency')),
        ]));
    }
}
