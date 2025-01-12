<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Application;

use App\Actions\Applications\ListApplications;
use App\Http\Requests\Pages\Applications\ListViaApiRequest;

readonly class GetApplicationsController
{
    public function __invoke(
        ListApplications $listApplications,
        ListViaApiRequest $request,
    ) {
        return $listApplications($request);
    }
}
