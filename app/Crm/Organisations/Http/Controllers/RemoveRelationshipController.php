<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Organisations\Http\Requests\RemoveRelationshipRequest;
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
        $part = Part::findOrFail($request->string('partId'));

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
        // remove the entire relationship by deleting the part.
        if ($request->has('keyIndividualId')) {
            $part->update([
                'metadata->keyIndividuals' => collect($part->metadata->keyIndividuals ?: [])
                    ->diff([$request->input('keyIndividualId')])
                    ->all(),
            ]);
        } else {
            $part->delete();
        }

        return response()->noContent();
    }
}
