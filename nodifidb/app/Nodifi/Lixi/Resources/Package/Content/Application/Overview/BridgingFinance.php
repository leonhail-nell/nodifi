<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Overview;

use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class BridgingFinance extends FlexibleDataTransferObject
{
    public ?int $bridgingTerm;

    public ?YesNo $capitaliseInterest;

    /** @var float|int|null */
    public $capitalisedInterestAmount;

    /** @var float|int|null */
    public $endDebt;

    /** @var float|int|null */
    public $estimatedSellingCosts;

    /** @var float|int|null */
    public $peakDebt;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'capitaliseInterest' => YesNo::tryFrom(data_get($parameters, 'capitaliseInterest')),
        ]));
    }
}
