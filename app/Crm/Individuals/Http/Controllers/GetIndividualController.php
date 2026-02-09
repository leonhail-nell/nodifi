<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Individuals\Data\Responses\IndividualData;
use App\Models\Crm\Individual;
use Illuminate\Http\Request;

final readonly class GetIndividualController
{
    public function __invoke(
        Request $request,
        Individual $individual,
    ) {
        abort_unless(filled($currentUser = $request->user()), 403);

        activity()
            ->event('viewed')
            ->performedOn($individual)
            ->causedBy($currentUser)
            ->log('Individual viewed');

        return IndividualData::fromIndividual($individual);
    }
}
