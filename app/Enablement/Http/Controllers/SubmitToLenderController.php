<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Actions\Applications\SubmitToLender;
use App\Data\Applications\ApplicationData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SubmitToLenderController
{
    #[Attributes\Operation(
        name: 'Submit to Lender',
        description: 'Submit application to lender.'
    )]
    #[Attributes\Tag(ApiGroup::Enablement->value)]
    #[Attributes\Response(ApplicationData::class)]
    public function __invoke(
        Request $request,
        Application $application,
        SubmitToLender $submitToLender,
    ) {
        Gate::denyIf($application->isClosed());

        return ApplicationData::fromApplication(
            $submitToLender(
                request: $request,
                application: $application
            )
        );
    }
}
