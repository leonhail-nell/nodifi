<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\ClientMandateDetails;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class InterestRateRange extends FlexibleDataTransferObject
{
    /** @var float|int|null */
    public $higherInterestRate;

    /** @var float|int|null */
    public $lowerInterestRate;
}
