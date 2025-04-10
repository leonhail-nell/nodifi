<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\ApplicationForms\AssetsAndLiabilities\Actions\EnsureExpensesHaveLiabilities;
use App\Enablement\Data\Responses\ApplicationData;
use App\Models\Application\Application;

class GetApplicationDetailsController
{
    public function __invoke(
        Application $application,
        EnsureExpensesHaveLiabilities $ensureExpensesHaveLiabilities,
    ): ApplicationData {
        abort_unless(
            $application->applicant_type?->isPerson() ?: false,
            400,
            'Only individual applications can view this resource.'
        );

        $application = $ensureExpensesHaveLiabilities->__invoke($application);

        return ApplicationData::fromApplication($application);
    }
}
