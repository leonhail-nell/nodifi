<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\People\Data\Responses\OccupancyData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetCopyableAddressesController
{
    #[Operation('Get Copyable Addresses')]
    #[Tag(ApiGroup::ApplicationFormsPeople->value)]
    #[Response(OccupancyData::class)]
    public function __invoke(
        Application $application,
        Person $person,
    ) {
        return OccupancyData::collection(
            $application
                ->load('addresses.occupancies')
                ->addresses
                ->map(fn ($address) => $address->occupancies->first())
                ->filter()
                ->values()
        );
    }
}
