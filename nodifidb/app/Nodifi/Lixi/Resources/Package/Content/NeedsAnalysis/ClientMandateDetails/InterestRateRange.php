<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\ClientMandateDetails;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class InterestRateRange extends FlexibleDataTransferObject
{
    public ?float $higherInterestRate;

    public ?float $lowerInterestRate;
}
