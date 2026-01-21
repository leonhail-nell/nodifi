<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Individuals\Data\Responses\MarketingData;
use App\Models\Crm\Individual;

final readonly class GetMarketingController
{
    public function __invoke(Individual $individual)
    {
        return MarketingData::fromIndividual($individual);
    }
}
