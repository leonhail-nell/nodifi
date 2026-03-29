<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Http\Requests\RemoveRelationshipRequest;
use App\Models\Application\Part;
use App\Models\Crm\Organisation;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class RemoveRelationshipController
{
    public function __invoke(
        Organisation $organisation,
        RemoveRelationshipRequest $request,
    ): Response {
        $part = Part::findOrFail($request->string('partId')->value());

        throw_if(
            condition: $part->isKeyContact() && $part->priority === 1,
            exception: ValidationException::withMessages([
                'partId' => 'Cannot remove a primary contact relationship.',
            ]),
        );

        throw_unless(
            condition: $organisation->parentParts->contains->hasKey($part->id)
            || $organisation->childParts->contains->hasKey($part->id),
            exception: ValidationException::withMessages([
                'partId' => 'Cannot remove a part that is not a direct relationship with the organisation.',
            ])
        );

        // If a key individual is supplied we remove it. Otherwise, we
        // remove the entire relationship by deleting the part. We determine
        // the relationship type by checking which side of the part tree the
        // organisation is on.
        match (true) {
            $request->has('keyIndividualId') && $organisation->childParts->contains->hasKey($part->id) => $part->update([
                'metadata->childKeyIndividuals' => collect($part->metadata->childKeyIndividuals ?: [])
                    ->diff([$request->input('keyIndividualId')])
                    ->all(),
            ]),
            $request->has('keyIndividualId') && $organisation->parentParts->contains->hasKey($part->id) => $part->update([
                'metadata->parentKeyIndividuals' => collect($part->metadata->parentKeyIndividuals ?: [])
                    ->diff([$request->input('keyIndividualId')])
                    ->all(),
            ]),
            default => $part->delete()
        };

        return response()->noContent();
    }
}
