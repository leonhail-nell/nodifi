<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\DownsizingHomeDetails;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;

class PropertyToSell extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $x_Property;
}
