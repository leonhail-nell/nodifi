<?php

declare(strict_types=1);

namespace App\Crm\Actions;

use App\Crm\Enums\RelationshipType;
use App\Models\Application\Part;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddCrmPart\AddCrmPart;
use Illuminate\Support\Collection;

class SaveOrganisationRelationship
{
    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Crm\Individual>  $keyIndividuals
     */
    public function __invoke(
        Organisation $organisation,
        Organisation|Individual $rootEntity,
        Kinds\Part $kind,
        RelationshipType $relationshipType,
        Collection $keyIndividuals = new Collection(),
    ): Part {
        throw_unless(
            condition: in_array($kind, $relationshipType->toValidKinds($rootEntity, $organisation)),
            exception: vsprintf('Part kind `%s` is not valid for relationship `%s`.', [
                $kind->label,
                $relationshipType->value,
            ]),
        );

        return match ($relationshipType) {
            RelationshipType::ConnectedOrganisation => $this->saveConnectedOrganisation(
                organisation: $organisation,
                rootEntity: $rootEntity,
                kind: $kind,
            ),
            RelationshipType::RelatedEntity => $this->saveRelatedEntity(
                organisation: $organisation,
                rootEntity: $rootEntity,
                kind: $kind,
                keyIndividuals: $keyIndividuals,
            ),
            RelationshipType::ProfessionalContact => $this->saveProfessionalContact(
                organisation: $organisation,
                rootEntity: $rootEntity,
                kind: $kind,
                keyIndividuals: $keyIndividuals,
            ),
        };
    }

    public function asConnectedOrganisation(
        Organisation $organisation,
        Organisation|Individual $rootEntity,
        Kinds\Part $kind,
    ) {
        return $this->__invoke(
            relationshipType: RelationshipType::ConnectedOrganisation,
            organisation: $organisation,
            rootEntity: $rootEntity,
            kind: $kind,
        );
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Crm\Individual>  $keyIndividuals
     */
    public function asRelatedEntity(
        Organisation $organisation,
        Organisation|Individual $rootEntity,
        Kinds\Part $kind,
        Collection $keyIndividuals = new Collection(),
    ) {
        return $this->__invoke(
            relationshipType: RelationshipType::RelatedEntity,
            organisation: $organisation,
            rootEntity: $rootEntity,
            kind: $kind,
            keyIndividuals: $keyIndividuals,
        );
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Crm\Individual>  $keyIndividuals
     */
    public function asProfessionalContact(
        Organisation $organisation,
        Organisation|Individual $rootEntity,
        Kinds\Part $kind,
        Collection $keyIndividuals = new Collection(),
    ) {
        return $this->__invoke(
            relationshipType: RelationshipType::ProfessionalContact,
            organisation: $organisation,
            rootEntity: $rootEntity,
            kind: $kind,
            keyIndividuals: $keyIndividuals,
        );
    }

    private function saveConnectedOrganisation(
        Organisation $organisation,
        Organisation|Individual $rootEntity,
        Kinds\Part $kind,
    ): Part {
        $existingPart = Part::query()
            ->where('parent_partable_id', $organisation->id)
            ->where('parent_partable_type', $organisation->getMorphClass())
            ->where('child_partable_id', $rootEntity->id)
            ->where('child_partable_type', $rootEntity->getMorphClass())
            ->where('kind_id', $kind->value)
            ->first();

        return $existingPart ?: AddCrmPart::make($organisation->owningBrokerGroup)
            ->add($rootEntity)
            ->to($organisation)
            ->as($kind)
            ->save();
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Crm\Individual>  $keyIndividuals
     */
    private function saveRelatedEntity(
        Organisation $organisation,
        Organisation|Individual $rootEntity,
        Kinds\Part $kind,
        Collection $keyIndividuals = new Collection(),
    ): Part {
        $this->ensureKeyIndividualsAreAttachedToOrganisation(
            $organisation,
            $keyIndividuals,
        );

        $existingPart = Part::query()
            ->where('parent_partable_id', $organisation->id)
            ->where('parent_partable_type', $organisation->getMorphClass())
            ->where('child_partable_id', $rootEntity->id)
            ->where('child_partable_type', $rootEntity->getMorphClass())
            ->where('kind_id', $kind->value)
            ->first();

        if (is_null($existingPart)) {
            return AddCrmPart::make($organisation->owningBrokerGroup)
                ->add($rootEntity)
                ->to($organisation)
                ->as($kind)
                ->withParentKeyIndividuals(...$keyIndividuals)
                ->save();
        }

        return tap($existingPart)->update([
            'metadata->parentKeyIndividuals' => collect($existingPart->metadata->parentKeyIndividuals ?: [])
                ->concat(collect($keyIndividuals)->map->id)
                ->unique()
                ->all(),
        ]);
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Crm\Individual>  $keyIndividuals
     */
    private function saveProfessionalContact(
        Organisation $organisation,
        Organisation|Individual $rootEntity,
        Collection $keyIndividuals,
        Kinds\Part $kind,
    ): Part {
        $this->ensureKeyIndividualsAreAttachedToOrganisation(
            $organisation,
            $keyIndividuals,
        );

        $existingPart = Part::query()
            ->where('parent_partable_id', $rootEntity->id)
            ->where('parent_partable_type', $rootEntity->getMorphClass())
            ->where('child_partable_id', $organisation->id)
            ->where('child_partable_type', $organisation->getMorphClass())
            ->where('kind_id', $kind->value)
            ->first();

        if (is_null($existingPart)) {
            return AddCrmPart::make($organisation->owningBrokerGroup)
                ->add($organisation)
                ->to($rootEntity)
                ->as($kind)
                ->withChildKeyIndividuals(...$keyIndividuals)
                ->save();
        }

        return tap($existingPart)->update([
            'metadata->childKeyIndividuals' => collect($existingPart->metadata->childKeyIndividuals ?: [])
                ->concat(collect($keyIndividuals)->map->id)
                ->unique()
                ->all(),
        ]);
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Crm\Individual>  $keyIndividuals
     */
    private function ensureKeyIndividualsAreAttachedToOrganisation(
        Organisation $organisation,
        Collection $keyIndividuals,
    ): void {
        throw_unless(
            condition: collect($keyIndividuals)
                ->reject(fn ($individual) => in_array($individual->id, $organisation
                    ->childParts
                    ->map->child_partable_id
                    ->all())
                )
                ->isEmpty(),
            exception: 'Key individuals must have a direct relationship with the related organisation.',
        );
    }
}
