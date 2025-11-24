<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Organisations\Data\Responses\OrganisationData;
use App\Models\Crm\Organisation;

class GetOrganisationController
{
    public function __invoke(Organisation $organisation)
    {
        return OrganisationData::fromOrganisation($organisation);
    }
}
