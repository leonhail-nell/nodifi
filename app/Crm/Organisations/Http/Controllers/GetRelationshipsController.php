<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Organisations\Data\Responses\RelationshipsData;
use App\Models\Crm\Organisation;

class GetRelationshipsController
{
    public function __invoke(
        Organisation $organisation,
    ) {
        return RelationshipsData::fromOrganisation($organisation);
    }
}
