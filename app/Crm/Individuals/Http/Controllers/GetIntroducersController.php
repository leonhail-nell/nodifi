<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Individuals\Data\Responses\IntroducersData;
use App\Models\Crm\Individual;

class GetIntroducersController
{
    public function __invoke(Individual $individual)
    {
        return IntroducersData::fromIndividual($individual);
    }
}
