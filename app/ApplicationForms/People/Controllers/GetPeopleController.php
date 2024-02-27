<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\People\Data\Responses\PersonData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetPeopleController extends Controller
{
    #[Operation('Get People for Application')]
    #[Tag('Application Steps')]
    #[Response(PersonData::class, isCollection: true)]
    public function __invoke(Application $application)
    {
        $this->authorize('view', $application);

        return PersonData::collection($application->people);
    }
}
