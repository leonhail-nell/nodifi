<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\Enums\ApiGroup;
use App\ApplicationForms\People\Data\Responses\OccupancyData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetAddressesForPersonController extends Controller
{
    #[Operation('Get Addresses for Person')]
    #[Tag(ApiGroup::People->value)]
    #[Response(OccupancyData::class, isCollection: true)]
    public function __invoke(Application $application, Person $person)
    {
        return OccupancyData::collection($person->occupancies);
    }
}
