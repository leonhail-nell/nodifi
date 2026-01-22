<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Models\Crm\Individual;

final readonly class ToggleMarketingConsentController
{
    public function __invoke(Individual $individual)
    {
        $individual->toggleMarketingConsent();

        return response()->noContent();
    }
}
