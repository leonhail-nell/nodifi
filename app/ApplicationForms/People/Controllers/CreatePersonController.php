<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\Actions\SavePersonForApplication;
use App\ApplicationForms\Data\Models\UpdatePersonData;
use App\ApplicationForms\Data\Responses\PersonData;
use App\ApplicationForms\People\Actions\ReattachPersonToLoan;
use App\ApplicationForms\People\Requests\CreatePersonRequest;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part;
use Illuminate\Validation\ValidationException;

class CreatePersonController
{
    public function __invoke(
        CreatePersonRequest $request,
        Application $application,
        SavePersonForApplication $savePerson,
        ReattachPersonToLoan $attachPerson,
    ) {
        throw_if(
            $application->loan->childParts->filter->isPeople()->count() > 1,
            ValidationException::withMessages([
                'person' => 'An application cannot have more than two people.',
            ])
        );

        throw_if(
            $application->isCommercial(),
            ValidationException::withMessages([
                'person' => 'An application for business purposes can only have a single applicant.',
            ])
        );

        $person = $savePerson(
            application: $application,
            personData: UpdatePersonData::fromCreatePersonRequest($request),
            person: $request->boolean('selectExisting') ? Person::findOrFail($request->input('existingContact')) : null
        );

        $attachPerson($person, Part::from($request->input('partKind')));

        return PersonData::fromPerson($person);
    }
}
