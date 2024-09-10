<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Actions\Applications\GetLenderFlow;
use App\Enablement\Data\Responses\LenderFlowData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class GetLenderFlowController
{
    #[Attributes\Operation(
        name: 'Get Lender Flow',
        description: 'Get the application lender flow.'
    )]
    #[Attributes\Tag(ApiGroup::Enablement->value)]
    #[Attributes\Response(LenderFlowData::class)]
    public function __invoke(
        Request $request,
        Application $application,
        GetLenderFlow $getLenderFlow,
    ) {
        Gate::denyIf($application->isClosed());

        return LenderFlowData::fromFlow($getLenderFlow(
            request: $request,
            application: $application
        ));
    }
}
