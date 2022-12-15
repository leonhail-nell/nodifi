<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\SocietyOne;

use App\Models\Application\Application;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\SocietyOneSubmitApplicationRequest;
use Illuminate\Support\Collection;

class SubmitApplicationQuote extends SocietyOneSubmitApplicationRequest
{
    public Applicant $applicant;

    public Address $currentAddress;

    public Employment $employment;

    public Loan $loan;

    public ?Address $previousAddress;

    public ?TermsAndConditions $termsAndConditions;

    public static function fromModel(Application $application): self
    {
        $primaryPerson = $application->getPrimaryPerson();

        return new static(
            collect([
                'loan' => Loan::fromModel($application->loan),
                'applicant' => Applicant::fromModel($application),
                'currentAddress' => Address::fromModel($primaryPerson->current_occupancy),
                'employment' => Employment::fromModel($application),
                'previousAddress' => Address::fromModel($primaryPerson->previous_occupancy),
            ])
            ->when($application->loan->isUnsecured(), fn (Collection $parameters) => $parameters->merge([
                'termsAndConditions' => TermsAndConditions::fromModel($application),
            ]))
            ->toArray()
        );
    }
}
