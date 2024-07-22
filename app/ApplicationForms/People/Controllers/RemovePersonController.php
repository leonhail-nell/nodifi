<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\People\Actions\ReattachPersonToLoan;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\OpenApi\Attributes;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class RemovePersonController
{
    #[Attributes\Operation(
        name: 'Remove Person',
        description: 'Removes the person from the application by disconnecting it from the loan in the part tree.'
    )]
    #[Attributes\Tag(ApiGroup::ApplicationFormsPeople->value)]
    #[Attributes\Response(status: Response::HTTP_NO_CONTENT)]
    public function __invoke(
        Application $application,
        Person $person,
        ReattachPersonToLoan $removePerson,
    ) {
        $applicants = $person->application->people->filter->isApplicant();

        throw_if(
            $applicants->count() === 1
            && $applicants->contains('id', $person->id),
            ValidationException::withMessages([
                'person' => "Cannot remove person {$person->display_name} as they are the only applicant on this application.",
            ])
        );

        $removePerson($person);

        return response()->noContent();
    }
}
