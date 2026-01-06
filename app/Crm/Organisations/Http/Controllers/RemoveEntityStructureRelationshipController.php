<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Organisations\Http\Requests\RemoveEntityStructureRelationshipRequest;
use App\Models\Crm\Organisation;
use App\Nodifi\Support\PartTree\Enums\CyclicDependencyStrategy;
use App\Nodifi\Support\PartTree\PartGroup;
use App\Nodifi\Support\PartTree\PartTree;
use Illuminate\Validation\ValidationException;

class RemoveEntityStructureRelationshipController
{
    public function __invoke(
        Organisation $organisation,
        RemoveEntityStructureRelationshipRequest $request,
    ) {
        $part = PartTree::make($organisation)
            ->withCyclicDependencyStrategy(CyclicDependencyStrategy::Stop)
            ->withTraversalOfParts(PartGroup::entityStructure())
            ->parts()
            ->first->hasKey($request->input('partId'));

        throw_if(
            condition: is_null($part),
            exception: ValidationException::withMessages([
                'partId' => 'This relationship does not belong to the organisation entity structure.',
            ]),
        );

        $part->delete();

        return response()->noContent();
    }
}
