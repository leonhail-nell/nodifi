<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Controllers;

use App\ApplicationForms\AssetsAndLiabilities\Actions\EnsureExpensesHaveLiabilities;
use App\ApplicationForms\AssetsAndLiabilities\Data\Responses\IndexApplicantData;
use App\Models\Application\Application;
use App\Models\Application\Business;

class GetBusinessAssetsAndLiabilitiesController
{
    public function __invoke(
        Application $application,
        Business $business,
        EnsureExpensesHaveLiabilities $ensureExpensesHaveLiabilities,
    ) {
        $application = $ensureExpensesHaveLiabilities->__invoke($application);

        return IndexApplicantData::fromBusiness($business);
    }
}
