<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers\PrimaryBorrower;

use App\ApplicationForms\Enquiry\Actions\ChangePrimaryBorrower;
use App\ApplicationForms\Enquiry\Data\Responses\PrimaryBorrowerData;
use App\Enums\Applications\ApplicationFormType;
use App\Models\Application\Application;
use App\Models\Application\Person;
use Illuminate\Validation\ValidationException;

final readonly class MakeIndividualPrimaryBorrowerController
{
    public function __invoke(
        Application $application,
        Person $person,
        ChangePrimaryBorrower $changePrimaryBorrower,
    ) {
        throw_if(
            $application->application_form_type !== ApplicationFormType::Commercial,
            ValidationException::withMessages([
                'application' => 'Individual primary borrowers are only supported on commercial applications.',
            ])
        );

        return PrimaryBorrowerData::tryFrom(
            $changePrimaryBorrower->__invoke($application, $person)
        );
    }
}
