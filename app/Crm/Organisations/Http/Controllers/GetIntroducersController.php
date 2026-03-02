<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Organisations\Data\Responses\OrganisationIntroducerData;
use App\Models\Crm\Organisation;

class GetIntroducersController
{
    public function __invoke(Organisation $organisation)
    {
        return OrganisationIntroducerData::fromOrganisation(
            $organisation
        );
    }
}
