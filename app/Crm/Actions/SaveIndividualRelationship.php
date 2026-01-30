<?php

declare(strict_types=1);

namespace App\Crm\Actions;

use App\Crm\Enums\RelationshipType;
use App\Models\Application\Part;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddCrmPart\AddCrmPart;

class SaveIndividualRelationship
{
    public function __invoke(
        Individual $individual,
        Organisation|Individual $rootEntity,
        Kinds\Part $kind,
    ): Part {
        throw_unless(
            condition: in_array($kind, RelationshipType::RelatedEntity->toValidKinds($rootEntity, $individual)),
            exception: vsprintf('Part kind `%s` is not valid for relationship `%s`.', [
                $kind->label,
                RelationshipType::RelatedEntity->value,
            ]),
        );

        $existingPart = Part::query()
            ->where('parent_partable_id', $individual->id)
            ->where('parent_partable_type', $individual->getMorphClass())
            ->where('child_partable_id', $rootEntity->id)
            ->where('child_partable_type', $rootEntity->getMorphClass())
            ->where('kind_id', $kind->value)
            ->first();

        return $existingPart ?: AddCrmPart::make($rootEntity->owningBrokerGroup)
            ->add($rootEntity)
            ->to($individual)
            ->as($kind)
            ->save();
    }

    public function asRelatedEntity(
        Individual $individual,
        Organisation|Individual $rootEntity,
        Kinds\Part $kind,
    ) {
        return $this->__invoke($individual, $rootEntity, $kind);
    }
}
