<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Controllers;

use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Nodifi\Support\FinancialObjects\FinancialObject;

class DeleteAssetController
{
    public function __invoke(
        Application $application,
        Asset $asset,
    ) {
        FinancialObject::from($asset)->delete();

        return response()->noContent();
    }
}
