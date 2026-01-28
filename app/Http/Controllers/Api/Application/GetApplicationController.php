<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Application;

use App\Data\Applications\ApplicationData;
use App\Data\Applications\LoanData;
use App\Models\Application\Application;
use Illuminate\Http\Request;

class GetApplicationController
{
    public function __invoke(
        Request $request,
        Application $application,
    ) {
        abort_unless(filled($currentUser = $request->user()), 403);

        activity()
            ->event('viewed')
            ->performedOn($application)
            ->causedBy($currentUser)
            ->log('Application viewed');

        return collect(ApplicationData::fromApplicationAndUser($application, $currentUser)->toArray())
            ->put('loan', LoanData::tryFrom($application->loan));
    }
}
