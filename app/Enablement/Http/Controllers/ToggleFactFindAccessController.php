<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Data\Applications\ApplicationData;
use App\Enablement\Actions\ToggleFactFindAccess;
use App\Models\Application\Application;
use Illuminate\Http\Request;

final readonly class ToggleFactFindAccessController
{
    public function __invoke(
        Request $request,
        Application $application,
        ToggleFactFindAccess $toggleFactFindAccess,
    ) {
        return ApplicationData::fromApplication(
            $toggleFactFindAccess->__invoke($application, $request->authenticatedUser())
        );
    }
}
