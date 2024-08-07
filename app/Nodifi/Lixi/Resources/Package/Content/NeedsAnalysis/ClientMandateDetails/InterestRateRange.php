<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\ClientMandateDetails;

use App\Nodifi\Lixi\LixiDataTransferObject;

class InterestRateRange extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $higherInterestRate;

    /** @var float|int|null */
    public $lowerInterestRate;
}
