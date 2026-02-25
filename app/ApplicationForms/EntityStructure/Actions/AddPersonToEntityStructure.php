<?php

declare(strict_types=1);

namespace App\ApplicationForms\EntityStructure\Actions;

use App\ApplicationForms\Actions\SavePersonForApplication;
use App\ApplicationForms\Data\Models\UpdatePersonData;
use App\Calculators\FinancialScorecards\Actions\CreateEntityScorecard;
use App\Crm\Actions\SaveIndividualFromPerson;
use App\Crm\Actions\SavePersonFromIndividual;
use App\Crm\Individuals\Actions\CheckForDuplicates;
use App\Crm\Individuals\Exceptions\UnacknowledgedDuplicateIndividualException;
use App\Enums\ApplicableEntityType;
use App\Models\Application\Application;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\User;

final readonly class AddPersonToEntityStructure
{
    public function __construct(
        private SavePersonForApplication $savePersonForApplication,
        private CheckForDuplicates $checkForDuplicates,
        private SavePersonFromIndividual $saveOrUpdatePersonFromIndividual,
        private SaveIndividualFromPerson $saveIndividualFromPerson,
        private CreateEntityScorecard $createEntityScorecard,
    ) {}

    public function __invoke(
        Application $application,
        User $authenticatedUser,
        Kinds\Part $partKind,
        ?string $firstName = null,
        ?string $lastName = null,
        ?string $mobile = null,
        ?string $email = null,
        ?ApplicableEntityType $applicableEntityType = null,
        ?string $entityId = null,
        bool $duplicateChecked = false,
        ?string $purpose = null,
        ?Part $parent = null,
    ): Part {
        $brokerGroup = $authenticatedUser->isNodifiUser()
            ? $authenticatedUser->defaultGroupOrFail()
            : null;

        throw_if(
            $brokerGroup?->can_access_new_crm
                && is_null($entityId)
                && $duplicateChecked === false
                && $this->checkForDuplicates->__invoke(
                    ownedByBrokerGroup: $brokerGroup,
                    firstName: $firstName ?: '',
                    lastName: $lastName ?: '',
                    phone: $mobile,
                    email: $email,
                )->isNotEmpty(),
            UnacknowledgedDuplicateIndividualException::class
        );

        $person = $this->savePersonForApplication->__invoke(
            application: $application,
            personData: is_null($entityId)
                ? UpdatePersonData::defaultOptional([
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'mobile_phone' => $mobile,
                    'email' => $email,
                    'is_sole_trader' => false,
                ])
                : UpdatePersonData::defaultOptional(),
            person: $applicableEntityType === ApplicableEntityType::Person && filled($entityId)
                ? Person::findOrFail($entityId)
                : null,
        );

        if (is_null($person->individual_id) && $brokerGroup?->can_access_new_crm && $applicableEntityType !== ApplicableEntityType::Person) {
            if ($applicableEntityType === ApplicableEntityType::Individual && filled($entityId)) {
                $this->saveOrUpdatePersonFromIndividual->__invoke(
                    individual: Individual::findOrFail($entityId),
                    application: $application,
                    person: $person,
                );
            } else {
                $this->saveIndividualFromPerson->__invoke(
                    person: $person,
                    owner: $authenticatedUser,
                    ownerGroup: $brokerGroup,
                    duplicateChecked: $duplicateChecked
                );
            }
        }

        $part = is_null($parent?->child)
            ? AddApplicationPart::make($application)->add($person)->toLoan()->as($partKind)->save()
            : AddApplicationPart::make($application)->add($person)->to($parent->child)->as($partKind)->save();

        if (filled($purpose)) {
            $part->update([
                'metadata->purpose' => $purpose,
            ]);
        }

        if ($partKind === Kinds\Part::specialPurposeVehicle()) {
            $this->createEntityScorecard->__invoke($person->refresh());
        }

        return $part;
    }
}
