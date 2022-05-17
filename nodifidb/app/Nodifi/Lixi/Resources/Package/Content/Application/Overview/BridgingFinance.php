<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Overview;

use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class BridgingFinance extends FlexibleDataTransferObject
{
    public ?YesNo $capitaliseInterest;

    public ?float $capitalisedInterestAmount;

    public ?float $endDebt;

    public ?float $estimatedSellingCosts;

    public ?float $peakDebt;

    public ?int $bridgingTerm;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'capitaliseInterest' => YesNo::tryFrom(data_get($parameters, 'capitaliseInterest')),
        ]));
    }
}
