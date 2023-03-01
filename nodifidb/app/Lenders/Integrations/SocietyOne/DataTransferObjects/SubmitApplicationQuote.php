<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\DataTransferObjects;

use App\Models\Application\Application;

class SubmitApplicationQuote extends SubmitApplicationRequest
{
    public Applicant $applicant;

    public Address $currentAddress;

    public Employment $employment;

    public Loan $loan;

    public ?Address $previousAddress;

    public TermsAndConditions $termsAndConditions;

    public static function fromModel(Application $application): self
    {
        $primaryPerson = $application->getPrimaryPerson();

        return new static([
            'loan' => Loan::fromModel($application->loan),
            'applicant' => Applicant::fromModel($application),
            'currentAddress' => Address::fromModel($primaryPerson->current_occupancy),
            'employment' => Employment::fromModel($application),
            'previousAddress' => Address::fromModel($primaryPerson->previous_occupancy),
            'termsAndConditions' => TermsAndConditions::fromModel($application),
        ]);
    }
}
