<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Actions\SaveIndividualRelationship;
use App\Crm\Actions\SaveOrganisationRelationship;
use App\Crm\Enums\RelationshipType;
use App\Crm\Http\Requests\AddIndividualRelationshipRequest;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class AddIndividualRelationshipController
{
    public function __invoke(
        Individual $individual,
        AddIndividualRelationshipRequest $request,
        SaveIndividualRelationship $saveIndividualRelationship,
        SaveOrganisationRelationship $saveOrganisationRelationship,
    ) {
        $relatedEntity = Individual::findOrFail($request->string('individualId')->value());

        $throughOrganisation = Organisation::find($request->string('throughOrganisationId')->value());

        $relationship = RelationshipType::from($request->input('relationshipType'));

        $kind = Kinds\Part::from($request->input('kind'));

        throw_unless(
            condition: is_null($throughOrganisation) || $throughOrganisation
                ->childParts
                ->contains(fn ($part) => $part->child_partable_id === $relatedEntity->id),
            exception: ValidationException::withMessages([
                'throughOrganisation' => 'The related individual must have a direct relationship with the through organisation.',
            ]),
        );

        throw_unless(
            condition: in_array($kind, $relationship->toValidKinds($individual, $relatedEntity)),
            exception: ValidationException::withMessages([
                'kind' => 'Kind is not valid for this parent and child.',
            ]),
        );

        match ($relationship) {
            RelationshipType::RelatedEntity => $saveIndividualRelationship->asRelatedEntity(
                individual: $relatedEntity,
                rootEntity: $individual,
                kind: $kind,
            ),
            RelationshipType::ProfessionalContact => $saveOrganisationRelationship->asProfessionalContact(
                organisation: $throughOrganisation ?: throw new RuntimeException('Organisation is required.'),
                rootEntity: $individual,
                kind: $kind,
                keyIndividuals: collect([$relatedEntity]),
            ),
            default => throw new RuntimeException('Unsupported relationship.'),
        };

        return response()->noContent();
    }
}
