<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Organisations\Data\Responses\HomeData;
use App\Models\Crm\Organisation;

class GetHomeController
{
    public function __invoke(
        Organisation $organisation,
    ) {
        return HomeData::fromOrganisation($organisation);
    }
}
