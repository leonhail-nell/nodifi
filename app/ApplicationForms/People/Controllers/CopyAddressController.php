<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\Actions\SaveOccupancyForPerson;
use App\ApplicationForms\AssetsAndLiabilities\Concerns\GetsAssignedParties;
use App\ApplicationForms\Data\Models\UpdateOccupancyData;
use App\ApplicationForms\People\Requests\CopyAddressRequest;
use App\Models\Application\Application;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Illuminate\Validation\ValidationException;

class CopyAddressController
{
    use GetsAssignedParties;

    public function __invoke(
        CopyAddressRequest $request,
        Application $application,
        Person $person,
        SaveOccupancyForPerson $saveOccupancy,
    ) {
        /** @var \App\Models\Application\Occupancy $occupancyToCopy */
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

        if ($occupancy->isCurrent() && $request->boolean('sharedOwnership') && $application->isConsumer() && filled($occupancyToCopy->person)) {
            $parties = $this->parties($occupancyToCopy->person->id, [$occupancyToCopy->person->id, $person->id]);
            $assetToCopy = $occupancyToCopy->address->assets->first();
            $expenseToCopy = $occupancyToCopy->address->expenses->first();

            if (filled($assetToCopy) || filled($expenseToCopy)) {
                FinancialObject::from($assetToCopy ?: $expenseToCopy)->attachParties($parties);
            }
        }
    }
}
