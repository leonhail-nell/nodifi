<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\Actions\SavePersonForApplication;
use App\ApplicationForms\Data\Models\UpdatePersonData;
use App\ApplicationForms\Data\Responses\PersonData;
use App\ApplicationForms\People\Actions\ReattachPersonToLoan;
use App\ApplicationForms\People\Requests\CreatePersonRequest;
use App\Crm\Actions\SaveIndividualFromPerson;
use App\Crm\Actions\SavePersonFromIndividual;
use App\Enums\Applications\ApplicationFormType;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\Nodifi\Enum\Kinds\Part;
use Illuminate\Validation\ValidationException;

final readonly class CreatePersonController
{
    public function __invoke(
        CreatePersonRequest $request,
        Application $application,
        SavePersonForApplication $savePerson,
        SaveIndividualFromPerson $saveIndividualFromPerson,
        SavePersonFromIndividual $savePersonFromIndividual,
        ReattachPersonToLoan $attachPerson,
    ) {
        $activeUser = $request->authenticatedUser();
        $brokerGroup = $activeUser->defaultGroupOrFail();

        throw_if(
            $application->loanOrFail()->childParts->filter->isPeople()->count() > 1,
            ValidationException::withMessages([
                'person' => 'An application cannot have more than two people.',
            ])
        );

        throw_if(
            in_array($application->application_form_type, [ApplicationFormType::Business, ApplicationFormType::Commercial]),
            ValidationException::withMessages([
                'person' => 'Only individual applications can add people directly.',
            ])
        );

        $usingExistingPerson = $request->boolean('selectExisting') && $request->filled('existingContact');

        $person = $savePerson->__invoke(
            application: $application,
            personData: $usingExistingPerson
                ? UpdatePersonData::defaultOptional()
                : UpdatePersonData::fromCreatePersonRequest($request),
            person: $usingExistingPerson
                ? Person::whereKey($request->input('existingContact'))->firstOrFail()
                : null,
        );

        if (is_null($person->individual_id) && $activeUser->isNodifiUser() && $brokerGroup->can_access_new_crm && $request->isNotFilled('existingContact')) {
            if ($request->boolean('selectExisting') && $request->filled('existingIndividual')) {
                $savePersonFromIndividual->__invoke(
                    individual: Individual::whereKey($request->input('existingIndividual'))->firstOrFail(),
                    application: $application,
                    person: $person
                );
            } else {
                $saveIndividualFromPerson->__invoke(
                    person: $person,
                    owner: $activeUser,
                    ownerGroup: $brokerGroup,
                    duplicateChecked: true,
                );
            }
        }

        $attachPerson->__invoke($person, Part::from($request->input('partKind')));

        return PersonData::fromPerson($person);
    }
}
