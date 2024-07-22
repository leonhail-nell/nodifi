<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\Data\Responses\PersonData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetCopyableAddressHistoriesController
{
    #[Operation('Get Copyable Address Histories')]
    #[Tag(ApiGroup::ApplicationFormsPeople->value)]
    #[Response(PersonData::class)]
    public function __invoke(
        Application $application,
        Person $person,
    ) {
        return PersonData::collection(
            $application
                ->load('people.occupancies')
                ->people
                ->reject->is($person)
                ->reject(fn ($person) => $person->occupancies->isEmpty())
                ->values()
        );
    }
}
