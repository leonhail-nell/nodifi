<?php

declare(strict_types=1);

namespace App\ApplicationForms\Controllers\People;

use App\ApplicationForms\Data\People\PersonData;
use App\Http\Controllers\Controller;
use App\Models\Application\Person;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetPersonController extends Controller
{
    #[Operation('Get Person')]
    #[Tag('Application Steps')]
    #[Response(PersonData::class)]
    public function __invoke(Person $person)
    {
        $this->authorize('view', $person);

        return PersonData::from($person);
    }
}
