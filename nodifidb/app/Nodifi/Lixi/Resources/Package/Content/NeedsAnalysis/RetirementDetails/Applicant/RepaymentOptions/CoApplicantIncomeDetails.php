<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CoApplicantIncomeDetails extends FlexibleDataTransferObject
{
    public ?string $description;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\CoApplicantIncomeDetails\CoApplicant[]|null */
    public ?array $coApplicant;
}
