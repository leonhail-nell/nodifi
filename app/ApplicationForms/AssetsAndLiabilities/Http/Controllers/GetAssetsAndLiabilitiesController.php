<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Controllers;

use App\ApplicationForms\AssetsAndLiabilities\Actions\EnsureExpensesHaveLiabilities;
use App\ApplicationForms\AssetsAndLiabilities\Data\Responses\IndexData;
use App\Models\Application\Application;

class GetAssetsAndLiabilitiesController
{
    public function __invoke(
        Application $application,
        EnsureExpensesHaveLiabilities $ensureExpensesHaveLiabilities,
    ) {
        $application = $ensureExpensesHaveLiabilities->__invoke($application);

        return IndexData::fromApplication($application);
    }
}
