<?php

namespace App\Nodifi\Lixi\Concerns;

use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Lixi\Resources\Contracts\Applicant;

trait IdentifiesApplicantPart
{
    protected function applicantKind(Applicant $applicant): ?Part
    {
        if ($applicant->isPrimaryApplicant() && $applicant->applicantType()->isBorrower()) {
            return Part::applicant();
        }

        if (! $applicant->isPrimaryApplicant() && $applicant->applicantType()->isBorrower()) {
            return Part::nonBorrowingSpouse();
        }

        if ($applicant->applicantType()->isGuarantor()) {
            return Part::guarantor();
        }

        return null;
    }
}
