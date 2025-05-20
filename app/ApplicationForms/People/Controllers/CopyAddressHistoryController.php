<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\Actions\SaveOccupancyForPerson;
use App\ApplicationForms\AssetsAndLiabilities\Concerns\GetsAssignedParties;
use App\ApplicationForms\Data\Models\UpdateOccupancyData;
use App\ApplicationForms\People\Requests\CopyAddressHistoryRequest;
use App\Models\Application\Application;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Illuminate\Validation\ValidationException;

class CopyAddressHistoryController
{
    use GetsAssignedParties;

    public function __invoke(
        SaveOccupancyForPerson $saveOccupancy,
        CopyAddressHistoryRequest $request,
        Application $application,
        Person $person,
    ) {
        /** @var \App\Models\Application\Person $personToCopy */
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
            ->map(function (Occupancy $occupancyToCopy) use ($saveOccupancy, $person, $application, $personToCopy) {
                $saveOccupancy(
                    person: $person,
                    application: $application,
                    occupancyData: UpdateOccupancyData::from($occupancyToCopy)
                )
                    ->address()
                    ->associate($occupancyToCopy->address)
                    ->save();

                $parties = $this->parties($personToCopy->id, [$personToCopy->id, $person->id]);
                $assetToCopy = $occupancyToCopy->address?->assets->first();
                $expenseToCopy = $occupancyToCopy->address?->expenses->first();

                if (filled($assetToCopy) || filled($expenseToCopy)) {
                    FinancialObject::from($assetToCopy ?: $expenseToCopy)->attachParties($parties);
                }
            });
    }
}
