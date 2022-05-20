<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\LenderAcceptableAssetsDetails;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;

class Asset extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $x_Asset;

    public function references(): array
    {
        return [
            'x_Asset',
        ];
    }
}
