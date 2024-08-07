<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\DownsizingHomeDetails;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;

class AcceptableAsset extends LixiDataTransferObject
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
