<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\Enums\ApiGroup;
use App\ApplicationForms\People\Data\Responses\PersonData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetPersonController extends Controller
{
    #[Operation('Get Person')]
    #[Tag(ApiGroup::People->value)]
    #[Response(PersonData::class)]
    public function __invoke(Application $application, Person $person)
    {
        return PersonData::from($person);
    }
}
