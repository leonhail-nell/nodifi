<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis;

use App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\RepaymentOptions;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RetirementDetails extends FlexibleDataTransferObject
{
    /** @var \App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant[]|null */
    public ?array $applicant;

    public ?RepaymentOptions $repaymentOptions;
}
