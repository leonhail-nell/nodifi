<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Organisations\Data\Responses\TreeData;
use App\Models\Crm\Organisation;

class GetEntityStructureController
{
    public function __invoke(
        Organisation $organisation,
    ) {
        return TreeData::fromOrganisationAsEntityStructure($organisation);
    }
}
