<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Controllers;

use App\ApplicationForms\Incomes\Data\Responses\ApplicantData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Validation\ValidationException;

class GetApplicantController
{
    #[Operation('Get Applicant with Incomes')]
    #[Tag(ApiGroup::ApplicationFormsIncomes->value)]
    #[Response(ApplicantData::class)]
    public function __invoke(
        Application $application,
        Person $person,
    ) {
        $applicant = $application
            ->loan
            ->childParts
            ->first(fn ($part) => $part->isPeople() && $part->child->is($person));

        throw_if(
            is_null($applicant),
            ValidationException::withMessages([
                'person' => 'Provided person is not an applicant.',
            ])
        );

        return ApplicantData::fromPersonPart($applicant);
    }
}
