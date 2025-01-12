<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Data\Responses\SecurityIndexData;
use App\Models\Application\Application;

final readonly class GetSecuritiesController
{
    public function __invoke(
        Application $application,
    ) {
        return $application
            ->purchases
            ->map(SecurityIndexData::fromPurchase(...));
    }
}
