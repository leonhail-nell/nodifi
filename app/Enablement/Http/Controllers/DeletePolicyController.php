<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Models\Application\Application;
use App\Models\Application\Purchase;

final readonly class DeletePolicyController
{
    public function __invoke(
        Application $application,
        Purchase $policy,
    ) {
        $policy->delete();

        return response()->noContent();
    }
}
