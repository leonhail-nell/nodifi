<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Actions\Applications\StatusStage;
use App\Enablement\Http\Requests\SaveStageAndStatusRequest;
use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\OpenApi\Attributes;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class ChangeStageAndStatusController extends Controller
{
    #[Attributes\Operation('Change Application Stage and Status')]
    #[Attributes\Tag(ApiGroup::Enablement->value)]
    #[Attributes\Request(SaveStageAndStatusRequest::class)]
    #[Attributes\Response(status: Response::HTTP_NO_CONTENT)]
    public function __invoke(
        SaveStageAndStatusRequest $request,
        Application $application,
        StatusStage $changeStatusAndStage,
    ) {
        Gate::denyIf($application->isClosed());

        $changeStatusAndStage(
            $application,
            ApplicationStatus::from($request->status),
            ApplicationStage::from($request->stage),
        );

        return response()->noContent();
    }
}
