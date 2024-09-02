<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Application;

use App\Data\Applications\ApplicationData;
use App\Data\Applications\LoanData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetApplicationController
{
    #[Operation('Get Application')]
    #[Tag(ApiGroup::ApplicationFormsApplications->value)]
    #[Response(ApplicationData::class)]
    public function __invoke(Application $application)
    {
        return collect(ApplicationData::from($application)->toArray())
            ->put('loan', LoanData::tryFrom($application->loan));
    }
}
