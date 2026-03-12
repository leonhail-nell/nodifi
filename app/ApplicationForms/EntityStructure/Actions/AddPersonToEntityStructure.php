<?php

declare(strict_types=1);

namespace App\ApplicationForms\EntityStructure\Actions;

use App\ApplicationForms\Actions\SavePersonForApplication;
use App\ApplicationForms\Data\Models\UpdatePersonData;
use App\Calculators\FinancialScorecards\Actions\CreateEntityScorecard;
use App\Crm\Actions\SaveIndividualFromPerson;
use App\Crm\Actions\SavePersonFromIndividual;
use App\Enums\ApplicableEntityType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\Nodifi\Support\AddCrmPart\AddCrmPart;
use App\User;

final readonly class AddPersonToEntityStructure
{
    public function __construct(
        private SavePersonForApplication $savePersonForApplication,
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
        ?string $purpose = null,
        ?Part $parent = null,
    ): Part {
        $brokerGroup = $application->groupOrFail();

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

        if (is_null($person->individual_id) && $authenticatedUser->isNodifiUser() && $brokerGroup->can_access_new_crm && $applicableEntityType !== ApplicableEntityType::Person) {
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
                    duplicateChecked: true,
                );
            }
        }

        $part = is_null($parent?->child)
            ? AddApplicationPart::make($application)
                ->add($person)
                ->toLoan()
                ->as($partKind)
                ->withPriority($partKind === Kinds\Part::applicant() ? 1 : null)
                ->save()
            : AddApplicationPart::make($application)
                ->add($person)
                ->to($parent->child)
                ->as($partKind)
                ->save();

        if (filled($purpose)) {
            $part->update([
                'metadata->purpose' => $purpose,
            ]);
        }

        if ($partKind->equals(Kinds\Part::applicant(), Kinds\Part::specialPurposeVehicle())) {
            $this->createEntityScorecard->__invoke($person->refresh());
        }

        $this->ensureRelationshipExistsInStandaloneCrm(
            person: $person,
            parent: $parent,
            kind: $partKind,
        );

        return $part;
    }

    private function ensureRelationshipExistsInStandaloneCrm(
        Person $person,
        ?Part $parent,
        Kinds\Part $kind,
    ): void {
        // If the parent is null, this person is being added to the loan and
        // does not require a relationship in the CRM.
        if (is_null($parent)) {
            return;
        }

        $individual = $person->individual;

        $parentEntityInCrm = match (true) {
            $parent->child instanceof Person => $parent->child->individual,
            $parent->child instanceof Business => $parent->child->organisation,
            default => null,
        };

        // If the user does not use the standalone CRM (or if the entities
        // don't exist for some other reason) we cannot create
        // the relationships.
        if (is_null($parentEntityInCrm) || is_null($individual)) {
            return;
        }

        $existingPart = Part::query()
            ->where('parent_partable_id', $parentEntityInCrm->id)
            ->where('parent_partable_type', $parentEntityInCrm->getMorphClass())
            ->where('child_partable_id', $individual->id)
            ->where('child_partable_type', $individual->getMorphClass())
            ->where('kind_id', $kind->value)
            ->first();

        if (filled($existingPart)) {
            return;
        }

        AddCrmPart::make($parentEntityInCrm->owningBrokerGroup)
            ->add($individual)
            ->to($parentEntityInCrm)
            ->as($kind)
            ->save();
    }
}
