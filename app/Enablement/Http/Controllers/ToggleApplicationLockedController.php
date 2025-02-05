<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Data\Applications\ApplicationData;
use App\Enablement\Actions\ToggleApplicationLocked;
use App\Models\Application\Application;
use Illuminate\Http\Request;

final readonly class ToggleApplicationLockedController
{
    public function __invoke(
        Request $request,
        Application $application,
        ToggleApplicationLocked $toggleApplicationLocked,
    ) {
        return ApplicationData::fromApplication(
            $toggleApplicationLocked->__invoke($application, $request->user())
        );
    }
}
