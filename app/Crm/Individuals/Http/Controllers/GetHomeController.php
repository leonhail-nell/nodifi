<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Individuals\Data\Responses\HomeData;
use App\Models\Crm\Individual;

final readonly class GetHomeController
{
    public function __invoke(
        Individual $individual,
    ) {
        return HomeData::fromIndividual($individual);
    }
}
