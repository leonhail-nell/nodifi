<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\Actions\SaveOccupancyForPerson;
use App\ApplicationForms\Data\Models\UpdateOccupancyData;
use App\ApplicationForms\Enums\ApiGroup;
use App\ApplicationForms\People\Requests\CopyAddressHistoryRequest;
use App\Models\Application\Application;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Tag;
use Illuminate\Validation\ValidationException;

class CopyAddressHistoryController
{
    #[Operation('Copy Address History')]
    #[Tag(ApiGroup::People->value)]
    #[Request(CopyAddressHistoryRequest::class)]
    public function __invoke(
        SaveOccupancyForPerson $saveOccupancy,
        CopyAddressHistoryRequest $request,
        Application $application,
        Person $person,
    ) {
        $personToCopy = Person::findOrFail($request->personId);

        throw_unless(
            $personToCopy->application?->is($application),
            ValidationException::withMessages([
                'personId' => 'Person to copy addresses from does not belong to this application.',
            ])
        );

        throw_unless(
            $person->occupancies->isEmpty(),
            ValidationException::withMessages([
                'person' => 'A person must have an empty address history to copy from another.',
            ])
        );

        $personToCopy
            ->occupancies
            ->map(fn (Occupancy $occupancyToCopy) => $saveOccupancy(
                person: $person,
                application: $application,
                occupancyData: UpdateOccupancyData::from($occupancyToCopy)
            )
                ->address()
                ->associate($occupancyToCopy->address)
                ->save()
            );
    }
}
