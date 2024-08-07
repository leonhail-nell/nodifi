<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\CoApplicantIncomeDetails;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;

class CoApplicant extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $x_Applicant;

    public function references(): array
    {
        return [
            'x_Applicant',
        ];
    }
}
