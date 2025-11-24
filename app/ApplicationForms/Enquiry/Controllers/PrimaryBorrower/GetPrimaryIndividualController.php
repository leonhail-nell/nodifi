<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers\PrimaryBorrower;

use App\ApplicationForms\Data\Responses\PersonData;
use App\Enums\Applications\ApplicationFormType;
use App\Models\Application\Application;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;

final readonly class GetPrimaryIndividualController
{
    public function __invoke(
        Application $application,
    ) {
        throw_if(
            $application->application_form_type !== ApplicationFormType::Commercial || is_null($primaryApplicant = $application->primaryApplicant()),
            ValidationException::withMessages([
                'application' => 'Application must be a commercial application with a primary applicant to retrieve primary individual details.',
            ])
        );

        return PersonData::fromPerson($primaryApplicant);
    }
}
