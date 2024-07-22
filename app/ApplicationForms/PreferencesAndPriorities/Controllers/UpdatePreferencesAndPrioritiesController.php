<?php

declare(strict_types=1);

namespace App\ApplicationForms\PreferencesAndPriorities\Controllers;

use App\ApplicationForms\Data\Models\UpdateBidData;
use App\ApplicationForms\Data\Models\UpdateLoanData;
use App\ApplicationForms\PreferencesAndPriorities\Data\Responses\PreferencesAndPrioritiesData;
use App\ApplicationForms\PreferencesAndPriorities\Requests\UpdatePreferencesAndPrioritiesRequest;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class UpdatePreferencesAndPrioritiesController
{
    #[Operation('Update Preferences & Priorities')]
    #[Tag(ApiGroup::ApplicationFormsPreferencesAndPriorities->value)]
    #[Request(UpdatePreferencesAndPrioritiesRequest::class)]
    #[Response(PreferencesAndPrioritiesData::class)]
    public function __invoke(
        UpdatePreferencesAndPrioritiesRequest $request,
        Application $application,
    ) {
        $application->bid()->firstOrCreate();

        $application->loan->update(
            UpdateLoanData::from($request)->toArray()
        );

        $application->bid->update(
            UpdateBidData::from($request)->toArray()
        );

        return PreferencesAndPrioritiesData::from($application->refresh());
    }
}
