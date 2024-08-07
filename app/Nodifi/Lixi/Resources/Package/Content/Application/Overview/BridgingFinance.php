<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Overview;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class BridgingFinance extends LixiDataTransferObject
{
    public ?int $bridgingTerm;

    /** @var float|int|null */
    public $capitalisedInterestAmount;

    public ?YesNo $capitaliseInterest;

    /** @var float|int|null */
    public $endDebt;

    /** @var float|int|null */
    public $estimatedSellingCosts;

    /** @var float|int|null */
    public $peakDebt;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'capitaliseInterest' => YesNo::tryFrom(data_get($parameters, 'capitaliseInterest')),
        ]));
    }
}
