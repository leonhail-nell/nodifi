<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Application;

use App\Actions\Applications\ListApplications;
use App\Data\Applications\ApplicationListData;
use App\Http\Requests\Pages\Applications\ListViaApiRequest;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

readonly class GetApplicationsController
{
    #[Operation('Get Applications')]
    #[Tag('Applications')]
    #[Response(ApplicationListData::class, isCollection: true, isPaginated: true)]
    public function __invoke(
        ListApplications $listApplications,
        ListViaApiRequest $request,
    ) {
        return $listApplications($request);
    }
}
