<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Controllers;

use App\ApplicationForms\AssetsAndLiabilities\Actions\SaveLiability;
use App\ApplicationForms\AssetsAndLiabilities\Concerns\GetsAssignedParties;
use App\ApplicationForms\AssetsAndLiabilities\Data\Responses\LiabilityFormData;
use App\ApplicationForms\AssetsAndLiabilities\Http\Requests\SaveLiabilityRequest;
use App\ApplicationForms\Data\Models\UpdateExpenseData;
use App\ApplicationForms\Data\Models\UpdateLiabilityData;
use App\Models\Application\Application;
use App\Models\Application\Liability;

class UpdateLiabilityController
{
    use GetsAssignedParties;

    public function __invoke(
        SaveLiabilityRequest $request,
        Application $application,
        Liability $liability,
        SaveLiability $saveLiability,
    ) {
        return LiabilityFormData::fromLiability($saveLiability(
            liability: $liability,
            application: $application,
            parties: $this->parties(
                $request->input('assignedToKind'),
                $request->input('assignedTo')
            ),
            liabilityData: UpdateLiabilityData::fromSaveLiabilityRequest($request),
            expenseData: UpdateExpenseData::fromSaveLiabilityRequest($request)
        ));
    }
}
