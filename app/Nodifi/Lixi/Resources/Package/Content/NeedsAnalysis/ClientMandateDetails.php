<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\ClientMandateDetails\InterestRateRange;

class ClientMandateDetails extends LixiDataTransferObject
{
    public ?InterestRateRange $interestRateRange;

    /** @var float|int|null */
    public $LVRTarget;
}
