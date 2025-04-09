<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Data\Responses\PurchasesIndexData;
use App\Models\Application\Application;

final readonly class GetSecuritiesController
{
    public function __invoke(
        Application $application,
    ): PurchasesIndexData {
        return PurchasesIndexData::fromApplication($application);
    }
}
