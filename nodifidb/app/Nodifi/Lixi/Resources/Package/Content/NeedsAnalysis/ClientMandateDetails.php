<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\ClientMandateDetails\InterestRateRange;

class ClientMandateDetails extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $LVRTarget;

    public ?InterestRateRange $interestRateRange;
}
