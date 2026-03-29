<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Organisations\Http\Requests\AddEntityStructureRelationshipRequest;
use App\Models\Application\Part;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddCrmPart\AddCrmPart;
use App\Nodifi\Support\PartTree\Enums\CyclicDependencyStrategy;
use App\Nodifi\Support\PartTree\PartGroup;
use App\Nodifi\Support\PartTree\PartTree;
use Illuminate\Validation\ValidationException;

class AddEntityStructureRelationshipController
{
    public function __invoke(
        Organisation $organisation,
        AddEntityStructureRelationshipRequest $request,
    ) {
        $parent = $organisation->hasKey($request->input('parentId'))
            ? $organisation
            : PartTree::make($organisation)
                ->withCyclicDependencyStrategy(CyclicDependencyStrategy::Stop)
                ->withTraversalOfParts(PartGroup::entityStructure())
                ->entities()
                ->first->hasKey($request->input('parentId'));

        throw_if(
            condition: is_null($parent),
            exception: ValidationException::withMessages([
                'parentId' => 'This relationship does not belong to the organisation entity structure.',
            ]),
        );

        $child = $request->filled('organisationId')
            ? Organisation::findOrFail($request->string('organisationId')->value())
            : Individual::findOrFail($request->string('individualId')->value());

        $kind = Kinds\Part::from($request->input('kind'));

        throw_if(
            condition: Part::where('parent_partable_type', $parent->getMorphClass())
                ->where('parent_partable_id', $parent->id)
                ->where('child_partable_type', $child->getMorphClass())
                ->where('child_partable_id', $child->id)
                ->where('kind_id', $kind->value)
                ->exists(),
            exception: ValidationException::withMessages([
                'kind' => 'This relationship already exists for the specified organisation and part kind.',
            ]),
        );

        AddCrmPart::make($organisation->owningBrokerGroup)
            ->add($child)
            ->to($parent)
            ->as($kind)
            ->save();

        return response()->noContent();
    }
}
