<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Organisations\Http\Requests\MakeKeyContactPrimaryRequest;
use App\Models\Application\Part;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;

class MakeKeyContactPrimaryController
{
    public function __invoke(
        Organisation $organisation,
        MakeKeyContactPrimaryRequest $request,
    ) {
        Part::where('parent_partable_type', $organisation->getMorphClass())
            ->where('parent_partable_id', $organisation->id)
            ->where('kind_id', Kinds\Part::keyContact()->value)
            ->update(['priority' => null]);

        Part::where('parent_partable_type', $organisation->getMorphClass())
            ->where('parent_partable_id', $organisation->id)
            ->where('child_partable_type', new Individual()->getMorphClass())
            ->where('child_partable_id', $request->input('individualId'))
            ->where('kind_id', Kinds\Part::keyContact()->value)
            ->update(['priority' => 1]);

        return response()->noContent();
    }
}
