<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers\PrimaryBorrower;

use App\ApplicationForms\Data\Responses\BorrowerData;
use App\ApplicationForms\Enquiry\Actions\ChangePrimaryBorrower;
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

        return BorrowerData::tryFrom(
            $changePrimaryBorrower->__invoke($application, $person)
        );
    }
}
