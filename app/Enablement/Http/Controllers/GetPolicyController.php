<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Data\Responses\PolicyData;
use App\Models\Application\Application;
use App\Models\Application\Purchase;

final readonly class GetPolicyController
{
    public function __invoke(
        Application $application,
        Purchase $policy,
    ): PolicyData {
        return PolicyData::fromPurchase($policy);
    }
}
