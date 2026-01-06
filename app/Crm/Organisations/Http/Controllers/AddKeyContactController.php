<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Organisations\Http\Requests\AddKeyContactRequest;
use App\Models\Application\Part;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddCrmPart\AddCrmPart;
use Illuminate\Validation\ValidationException;

class AddKeyContactController
{
    public function __invoke(
        Organisation $organisation,
        AddKeyContactRequest $request,
    ) {
        $individuals = Individual::findOrFail($request->collect('individuals'));

        $individuals->map(fn ($individual) => throw_if(
            condition: Part::where('parent_partable_type', $organisation->getMorphClass())
                ->where('parent_partable_id', $organisation->id)
                ->where('child_partable_type', $individual->getMorphClass())
                ->where('child_partable_id', $individual->id)
                ->where('kind_id', Kinds\Part::keyContact()->value)
                ->exists(),
            exception: ValidationException::withMessages([
                'individuals' => 'This individual is already connected as a key contact to the organisation.',
            ]),
        ));

        $individuals->each(fn ($individual) => AddCrmPart::make($organisation->owningBrokerGroup)
            ->add($individual)
            ->to($organisation)
            ->as(Kinds\Part::keyContact())
            ->save()
        );

        return response()->noContent();
    }
}
