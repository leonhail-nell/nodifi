<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Controllers;

use App\Models\Application\Application;
use App\Models\Application\Liability;
use App\Nodifi\Support\FinancialObjects\FinancialObject;

class DeleteLiabilityController
{
    public function __invoke(
        Application $application,
        Liability $liability,
    ) {
        FinancialObject::from($liability)->delete();

        return response()->noContent();
    }
}
