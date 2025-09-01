<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Actions;

use App\Enablement\DirectIntegrations\Data\SupportedDirectIntegrationData;
use App\Enums\LenderSlug;

class ResolveSupportedDirectIntegrations
{
    /**
     * @return \App\Enablement\DirectIntegrations\Data\SupportedDirectIntegrationData[]
     */
    public function __invoke(): array
    {
        return collect(config('direct-integrations.supported_lenders'))
            ->flatMap(fn ($features, $lender) => array_map(fn ($feature) => new SupportedDirectIntegrationData(
                lender: LenderSlug::from($lender),
                feature: $feature,
            ), $features))
            ->all();
    }
}
