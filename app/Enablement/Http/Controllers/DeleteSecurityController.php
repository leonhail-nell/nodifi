<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Models\Application\Application;
use App\Models\Application\Purchase;

final readonly class DeleteSecurityController
{
    public function __invoke(
        Application $application,
        Purchase $purchase,
    ) {
        $purchase->delete();

        return response()->noContent();
    }
}
