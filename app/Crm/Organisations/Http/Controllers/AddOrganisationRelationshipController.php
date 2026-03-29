<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Actions\SaveOrganisationRelationship;
use App\Crm\Enums\RelationshipType;
use App\Crm\Http\Requests\AddOrganisationRelationshipRequest;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use Illuminate\Validation\ValidationException;

class AddOrganisationRelationshipController
{
    public function __invoke(
        Organisation $organisation,
        AddOrganisationRelationshipRequest $request,
        SaveOrganisationRelationship $saveOrganisationRelationship,
    ) {
        $relatedEntity = Organisation::findOrFail($request->string('organisationId')->value());

        $keyIndividuals = Individual::findMany($request->collect('keyIndividualIds')->all());

        $relationship = RelationshipType::from($request->input('relationshipType'));

        $kind = Kinds\Part::from($request->input('kind'));

        $childrenIds = $relatedEntity
            ->childParts
            ->filter->isKeyContact()
            ->map->child_partable_id
            ->values()
            ->all();

        throw_unless(
            condition: collect($keyIndividuals)
                ->reject(fn ($individual) => in_array($individual->id, $childrenIds))
                ->isEmpty(),
            exception: ValidationException::withMessages([
                'keyIndividuals' => 'Key individuals must be key contact of the related organisation.',
            ]),
        );

        throw_unless(
            condition: in_array($kind, $relationship->toValidKinds($organisation, $relatedEntity)),
            exception: ValidationException::withMessages([
                'kind' => 'Kind is not valid for this parent and child.',
            ]),
        );

        match ($relationship) {
            RelationshipType::ConnectedOrganisation => $saveOrganisationRelationship->asConnectedOrganisation(
                organisation: $relatedEntity,
                rootEntity: $organisation,
                kind: $kind,
            ),
            RelationshipType::RelatedEntity => $saveOrganisationRelationship->asRelatedEntity(
                organisation: $relatedEntity,
                rootEntity: $organisation,
                kind: $kind,
                keyIndividuals: $keyIndividuals,
            ),
            RelationshipType::ProfessionalContact => $saveOrganisationRelationship->asProfessionalContact(
                organisation: $relatedEntity,
                rootEntity: $organisation,
                kind: $kind,
                keyIndividuals: $keyIndividuals,
            ),
        };

        return response()->noContent();
    }
}
