<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis;

use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\ClientMandateDetails\InterestRateRange;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ClientMandateDetails extends FlexibleDataTransferObject
{
    /** @var float|int|null */
    public $LVRTarget;

    public ?InterestRateRange $interestRateRange;
}
