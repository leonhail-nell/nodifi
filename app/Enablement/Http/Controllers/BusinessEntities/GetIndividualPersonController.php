<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers\BusinessEntities;

use App\Enablement\Data\Responses\IndividualPersonData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\OpenApi\Attributes;

class GetIndividualPersonController
{
    #[Attributes\Operation(
        name: 'Get Person Details',
        description: 'Retrieve data to display from an business entity node.'
    )]
    #[Attributes\Tag(ApiGroup::Enablement->value)]
    #[Attributes\Response(IndividualPersonData::class)]
    public function __invoke(
        Application $application,
        Person $person,
    ): IndividualPersonData {
        return IndividualPersonData::fromPerson($person);
    }
}
