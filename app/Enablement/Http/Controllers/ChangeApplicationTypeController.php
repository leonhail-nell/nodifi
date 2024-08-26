<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Actions\ChangeApplicationType;
use App\Enablement\Http\Requests\ChangeApplicationTypeRequest;
use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Nodifi\Enum\ApplicantType;
use App\OpenApi\Attributes;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class ChangeApplicationTypeController extends Controller
{
    #[Attributes\Operation('Change Application Type')]
    #[Attributes\Tag(ApiGroup::Enablement->value)]
    #[Attributes\Request(ChangeApplicationTypeRequest::class)]
    #[Attributes\Response(status: Response::HTTP_NO_CONTENT)]
    public function __invoke(
        ChangeApplicationTypeRequest $request,
        Application $application,
        ChangeApplicationType $changeApplicationType,
    ) {
        Gate::denyIf($application->isClosed());

        $changeApplicationType(
            application: $application,
            toType: ApplicantType::tryFrom($request->input('type')),
            isForBusinessUse: $request->boolean('isForBusinessUse'),
        );

        return response()->noContent();
    }
}
