<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Application;

use App\Data\Applications\PurchaseData;
use App\Models\Application\Application;
use App\Models\Application\Purchase;

class SecuritiesController
{
    public function __invoke(Application $application)
    {
        return collect(PurchaseData::from($application->purchases));
    }

    public function edit(Purchase $purchase)
    {
        return PurchaseData::from($purchase);
    }
}
