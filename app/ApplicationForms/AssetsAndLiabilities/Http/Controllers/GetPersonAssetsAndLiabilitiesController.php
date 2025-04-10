<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Controllers;

use App\ApplicationForms\AssetsAndLiabilities\Actions\EnsureExpensesHaveLiabilities;
use App\ApplicationForms\AssetsAndLiabilities\Data\Responses\IndexApplicantData;
use App\Models\Application\Application;
use App\Models\Application\Person;

class GetPersonAssetsAndLiabilitiesController
{
    public function __invoke(
        Application $application,
        Person $person,
        EnsureExpensesHaveLiabilities $ensureExpensesHaveLiabilities,
    ) {
        $application = $ensureExpensesHaveLiabilities->__invoke($application);

        return IndexApplicantData::fromPerson($person);
    }
}
