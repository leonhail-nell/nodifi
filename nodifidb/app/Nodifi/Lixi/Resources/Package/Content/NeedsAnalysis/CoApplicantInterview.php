<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CoApplicantInterview extends FlexibleDataTransferObject
{
    /** @var \App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\CoApplicantInterview\Applicant[]|null */
    public ?array $applicant;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\CoApplicantInterview\Witness[]|null */
    public ?array $witness;
}
