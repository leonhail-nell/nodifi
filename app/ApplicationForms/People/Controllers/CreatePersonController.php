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
use App\Crm\Individuals\Actions\CheckForDuplicates;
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
        CheckForDuplicates $checkForDuplicates,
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
            $application->isCommercial(),
            ValidationException::withMessages([
                'person' => 'An application for business purposes can only have a single applicant.',
            ])
        );

        throw_if(
            $activeUser->isNodifiUser()
                && $brokerGroup->can_access_new_crm
                && $request->boolean('selectExisting') === false
                && $request->boolean('duplicateChecked') === false
                && $checkForDuplicates->__invoke(
                    ownedByBrokerGroup: $brokerGroup,
                    firstName: $request->input('personalDetails.firstName'),
                    lastName: $request->input('personalDetails.lastName'),
                    phone: $request->input('personalDetails.phone'),
                    email: $request->input('personalDetails.email'),
                )->isNotEmpty(),
            ValidationException::withMessages([
                'duplicateChecked' => 'You must acknowledge duplicates before creating this person.',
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
                    duplicateChecked: $request->boolean('duplicateChecked'),
                );
            }
        }

        $attachPerson->__invoke($person, Part::from($request->input('partKind')));

        return PersonData::fromPerson($person);
    }
}
