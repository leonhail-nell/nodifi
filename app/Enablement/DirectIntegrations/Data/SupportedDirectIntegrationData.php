<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Data;

use App\Enums\LenderFeature;
use App\Enums\LenderSlug;
use App\Models\Application\Application;

class SupportedDirectIntegrationData
{
    public function __construct(
        public LenderSlug $lender,
        public LenderFeature $feature,
    ) {}

    public function isSupportedBy(Application $application): bool
    {
        if (is_null($lender = LenderSlug::fromApplication($application))) {
            return false;
        }

        if (is_null($feature = LenderFeature::fromApplication($application))) {
            return false;
        }

        return $this->lender === $lender && $this->feature === $feature;
    }
}
