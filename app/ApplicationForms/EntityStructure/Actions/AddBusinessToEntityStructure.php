<?php

declare(strict_types=1);

namespace App\ApplicationForms\EntityStructure\Actions;

use App\ApplicationForms\Actions\SaveBusinessForApplication;
use App\ApplicationForms\Data\Models\UpdateBusinessData;
use App\Calculators\FinancialScorecards\Actions\CreateEntityScorecard;
use App\Crm\Actions\SaveBusinessFromOrganisation;
use App\Crm\Actions\SaveOrganisationFromBusiness;
use App\Crm\Organisations\Actions\CheckForDuplicates;
use App\Crm\Organisations\Exceptions\UnacknowledgedDuplicateOrganisationException;
use App\Enums\ApplicableEntityType;
use App\Enums\TrustType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\Nodifi\Support\AddCrmPart\AddCrmPart;
use App\User;

final readonly class AddBusinessToEntityStructure
{
    public function __construct(
        private SaveBusinessForApplication $saveBusinessForApplication,
        private CheckForDuplicates $checkForDuplicates,
        private SaveOrganisationFromBusiness $saveOrganisationFromBusiness,
        private SaveBusinessFromOrganisation $saveOrUpdateBusinessFromOrganisation,
        private CreateEntityScorecard $createEntityScorecard,
    ) {}

    public function __invoke(
        Application $application,
        User $authenticatedUser,
        Kinds\Part $partKind,
        ?string $entityName = null,
        ?string $abn = null,
        ?string $acn = null,
        ?Kinds\Business $entityType = null,
        ?ApplicableEntityType $applicableEntityType = null,
        ?string $entityId = null,
        ?TrustType $trustType = null,
        ?string $purpose = null,
        ?Part $parent = null,
    ): Part {
        $brokerGroup = $application->groupOrFail();

        throw_if(
            $authenticatedUser->isNodifiUser()
                && $brokerGroup->can_access_new_crm
                && is_null($entityId)
                && $this->checkForDuplicates->__invoke(
                    ownedByBrokerGroup: $brokerGroup,
                    abn: $abn,
                    acn: $acn,
                )->isNotEmpty(),
            UnacknowledgedDuplicateOrganisationException::class
        );

        $business = $this->saveBusinessForApplication->__invoke(
            application: $application,
            businessData: is_null($entityId)
                ? UpdateBusinessData::defaultOptional([
                    'kind_id' => $entityType?->value,
                    'business_legal_name' => $entityName,
                    'abn_number' => $abn,
                    'acn_number' => $acn,
                    'trust_type' => $entityType?->isTrust() ? $trustType : null,
                ])
                : UpdateBusinessData::defaultOptional(),
            business: $applicableEntityType === ApplicableEntityType::Business && filled($entityId)
                ? Business::findOrFail($entityId)
                : null,
        );

        if (is_null($business->organisation_id) && $authenticatedUser->isNodifiUser() && $brokerGroup->can_access_new_crm && $applicableEntityType !== ApplicableEntityType::Business) {
            if ($applicableEntityType === ApplicableEntityType::Organisation && filled($entityId)) {
                $this->saveOrUpdateBusinessFromOrganisation->__invoke(
                    organisation: Organisation::findOrFail($entityId),
                    application: $application,
                    business: $business,
                );
            } else {
                $this->saveOrganisationFromBusiness->__invoke(
                    business: $business,
                    owner: $authenticatedUser,
                    ownerGroup: $brokerGroup,
                    duplicateChecked: true,
                );
            }
        }

        $part = is_null($parent?->child)
            ? AddApplicationPart::make($application)
                ->add($business)
                ->toLoan()
                ->as($partKind)
                ->withPriority($partKind === Kinds\Part::applicant() ? 1 : null)
                ->save()
            : AddApplicationPart::make($application)
                ->add($business)
                ->to($parent->child)
                ->as($partKind)
                ->save();

        if (filled($purpose)) {
            $part->update([
                'metadata->purpose' => $purpose,
            ]);
        }

        $this->createEntityScorecard->__invoke($business->refresh());

        $this->ensureRelationshipExistsInStandaloneCrm(
            business: $business,
            parent: $parent,
            kind: $partKind,
        );

        return $part;
    }

    private function ensureRelationshipExistsInStandaloneCrm(
        Business $business,
        ?Part $parent,
        Kinds\Part $kind,
    ): void {
        // If the parent is null, this business is being added to the loan and
        // does not require a relationship in the CRM.
        if (is_null($parent)) {
            return;
        }

        $organisation = $business->organisation;

        $parentEntityInCrm = match (true) {
            $parent->child instanceof Person => $parent->child->individual,
            $parent->child instanceof Business => $parent->child->organisation,
            default => null,
        };

        // If the user does not use the standalone CRM (or if the entities
        // don't exist for some other reason) we cannot create
        // the relationships.
        if (is_null($parentEntityInCrm) || is_null($organisation)) {
            return;
        }

        $existingPart = Part::query()
            ->where('parent_partable_id', $parentEntityInCrm->id)
            ->where('parent_partable_type', $parentEntityInCrm->getMorphClass())
            ->where('child_partable_id', $organisation->id)
            ->where('child_partable_type', $organisation->getMorphClass())
            ->where('kind_id', $kind->value)
            ->first();

        if (filled($existingPart)) {
            return;
        }

        AddCrmPart::make($parentEntityInCrm->owningBrokerGroup)
            ->add($organisation)
            ->to($parentEntityInCrm)
            ->as($kind)
            ->save();
    }
}
