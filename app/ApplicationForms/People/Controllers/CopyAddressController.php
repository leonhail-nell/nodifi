<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\Actions\SaveOccupancyForPerson;
use App\ApplicationForms\Data\Models\UpdateOccupancyData;
use App\ApplicationForms\Enums\ApiGroup;
use App\ApplicationForms\People\Requests\CopyAddressRequest;
use App\Models\Application\Application;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Tag;
use Illuminate\Validation\ValidationException;

class CopyAddressController
{
    #[Operation('Copy Address')]
    #[Tag(ApiGroup::People->value)]
    #[Request(CopyAddressRequest::class)]
    public function __invoke(
        CopyAddressRequest $request,
        Application $application,
        Person $person,
        SaveOccupancyForPerson $saveOccupancy,
    ) {
        $occupancyToCopy = Occupancy::findOrFail($request->addressId);

        throw_unless(
            $occupancyToCopy->application?->is($application),
            ValidationException::withMessages([
                'addressId' => 'Address to be copied does not belong to the application.',
            ])
        );

        throw_unless(
            filled($occupancyToCopy->address),
            ValidationException::withMessages([
                'addressId' => 'Address has no address data to copy.',
            ])
        );

        $occupancy = $saveOccupancy(
            person: $person,
            application: $application,
            occupancyData: UpdateOccupancyData::from($request)
        );

        $occupancy
            ->address()
            ->associate($occupancyToCopy->address)
            ->save();
    }
}
