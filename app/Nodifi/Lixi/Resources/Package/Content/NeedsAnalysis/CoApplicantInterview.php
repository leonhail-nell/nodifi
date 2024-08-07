<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis;

use App\Nodifi\Lixi\LixiDataTransferObject;

class CoApplicantInterview extends LixiDataTransferObject
{
    /** @var \App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\CoApplicantInterview\Applicant[]|null */
    public ?array $applicant;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\CoApplicantInterview\Witness[]|null */
    public ?array $witness;
}
