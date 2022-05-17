<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis;

use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\RepaymentOptions;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RetirementDetails extends FlexibleDataTransferObject
{
    public ?RepaymentOptions $repaymentOptions;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant[]|null */
    public ?array $applicant;
}
