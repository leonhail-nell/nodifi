<?php

declare(strict_types=1);

namespace App\ApplicationForms\PreferencesAndPriorities\Controllers;

use App\ApplicationForms\Data\Models\UpdateBidData;
use App\ApplicationForms\Data\Models\UpdateCreditProposalDisclosureData;
use App\ApplicationForms\Data\Models\UpdateLoanData;
use App\ApplicationForms\PreferencesAndPriorities\Data\Responses\PreferencesAndPrioritiesData;
use App\ApplicationForms\PreferencesAndPriorities\Requests\UpdatePreferencesAndPrioritiesRequest;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Validation\ValidationException;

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
        throw_unless(
            condition: $application->requiresBid() || $application->requiresCpdd(),
            exception: ValidationException::withMessages([
                'user' => 'Must be BID or CPD user',
            ]),
        );

        if ($application->requiresBid()) {
            $application->bid()->firstOrCreate();

            $application->bid->update(
                UpdateBidData::fromUpdatePreferencesAndPrioritiesRequest($request)->toArray()
            );
        }

        if ($application->requiresCpdd()) {
            $application->creditProposalDisclosure()->firstOrCreate();

            $application->creditProposalDisclosure?->update(
                UpdateCreditProposalDisclosureData::fromUpdatePreferencesAndPrioritiesRequest($request)->toArray()
            );
        }

        $application->loan->update(
            UpdateLoanData::fromUpdatePreferencesAndPrioritiesRequest($request)->toArray()
        );

        return PreferencesAndPrioritiesData::fromApplication($application->refresh());
    }
}
