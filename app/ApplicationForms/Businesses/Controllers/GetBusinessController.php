<?php

declare(strict_types=1);

namespace App\ApplicationForms\Businesses\Controllers;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\Models\Application\Application;
use App\Models\Application\Business;
use Illuminate\Http\Request;

final readonly class GetBusinessController
{
    public function __invoke(
        Request $request,
        Application $application,
        Business $business,
    ) {
        return BusinessData::fromBusinessApplicationAndUser($business, $application, $request->authenticatedUser());
    }
}
