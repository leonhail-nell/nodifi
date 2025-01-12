<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Controllers;

use App\ApplicationForms\AssetsAndLiabilities\Data\Responses\InvestmentPropertyFormData;
use App\Models\Application\Application;
use App\Models\Application\Asset;

class GetInvestmentPropertyController
{
    public function __invoke(
        Application $application,
        Asset $asset,
    ) {
        return InvestmentPropertyFormData::fromAsset($asset);
    }
}
