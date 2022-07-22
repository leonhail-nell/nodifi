<?php

namespace App\Nodifi\Lixi\Resources\Contracts;

use App\Nodifi\Lixi\Enum\ApplicantType;

interface Applicant
{
    public function isPrimaryApplicant(): bool;

    public function applicantType(): ApplicantType;
}
