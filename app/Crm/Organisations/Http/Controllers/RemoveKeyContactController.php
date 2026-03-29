<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Organisations\Http\Requests\RemoveKeyContactRequest;
use App\Models\Application\Part;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;

class RemoveKeyContactController
{
    public function __invoke(
        Organisation $organisation,
        RemoveKeyContactRequest $request,
    ) {
        $individual = Individual::findOrFail($request->string('individualId')->value());

        Part::where('parent_partable_type', $organisation->getMorphClass())
            ->where('parent_partable_id', $organisation->id)
            ->where('child_partable_type', $individual->getMorphClass())
            ->where('child_partable_id', $individual->id)
            ->where('kind_id', Kinds\Part::keyContact()->value)
            ->get()
            ->each->delete();

        return response()->noContent();
    }
}
