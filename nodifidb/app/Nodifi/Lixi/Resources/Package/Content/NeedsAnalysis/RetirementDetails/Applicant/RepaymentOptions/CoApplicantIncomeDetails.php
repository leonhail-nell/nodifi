<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions;

use App\Nodifi\Lixi\LixiDataTransferObject;

class CoApplicantIncomeDetails extends LixiDataTransferObject
{
    /** @var \App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\CoApplicantIncomeDetails\CoApplicant[]|null */
    public ?array $coApplicant;

    public ?string $description;
}
