<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\DownsizingHomeDetails;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;

class PropertyToSell extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $x_Property;

    public function references(): array
    {
        return [
            'x_Property',
        ];
    }
}
