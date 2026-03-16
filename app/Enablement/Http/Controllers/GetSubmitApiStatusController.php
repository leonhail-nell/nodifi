<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enums\ConnectorTypeFeature;
use App\Lenders\Exceptions\ApiSubmissionException;
use App\Models\Application\Application;
use App\Models\Application\ConnectorType;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

final readonly class GetSubmitApiStatusController
{
    public function __invoke(
        Application $application,
    ) {
        Gate::denyIf($application->isClosed());

        abort_if(
            is_null($application->loan?->actualLender),
            Response::HTTP_BAD_REQUEST,
            ApiSubmissionException::noLenderSelected()->getMessage()
        );

        $feature = ConnectorTypeFeature::fromApplication($application);

        $supportsSubmission = $feature
            && ConnectorType::active()
                ->supports($feature)
                ->where('lender_id', $application->loan->actualLender->id)
                ->exists();

        abort_if(
            ! $supportsSubmission,
            Response::HTTP_BAD_REQUEST,
            ApiSubmissionException::notSupported($application->loan->actualLender->name)->getMessage()
        );

        return response()->noContent();
    }
}
