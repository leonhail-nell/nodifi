<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Data\Responses\RelationshipsData;
use App\Models\Crm\Individual;

final readonly class GetRelationshipsController
{
    public function __invoke(
        Individual $individual,
    ): RelationshipsData {
        return RelationshipsData::fromIndividual($individual);
    }
}
