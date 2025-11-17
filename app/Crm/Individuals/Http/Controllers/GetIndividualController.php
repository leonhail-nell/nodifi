<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Individuals\Data\Responses\IndividualData;
use App\Models\Crm\Individual;

final readonly class GetIndividualController
{
    public function __invoke(
        Individual $individual,
    ) {
        return IndividualData::fromIndividual($individual);
    }
}
