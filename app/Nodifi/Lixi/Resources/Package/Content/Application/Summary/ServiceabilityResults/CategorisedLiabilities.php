<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults;

use App\Nodifi\Lixi\Enum\LiabilityExistenceGrouping;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class CategorisedLiabilities extends LixiDataTransferObject
{
    public ?LiabilityExistenceGrouping $liabilityExistenceGrouping;

    public ?YesNo $refinanced;

    /** @var float|int|null */
    public $totalOutstandingBalance;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'liabilityExistenceGrouping' => LiabilityExistenceGrouping::tryFrom(data_get($parameters, 'liabilityExistenceGrouping')),
            'refinanced' => YesNo::tryFrom(data_get($parameters, 'refinanced')),
        ]));
    }
}
