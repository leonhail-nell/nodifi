<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Data;

use App\Enums\LenderFeature;
use App\Enums\LenderSlug;

class SupportedDirectIntegrationData
{
    public function __construct(
        public LenderSlug $lender,
        public LenderFeature $feature,
    ) {}
}
