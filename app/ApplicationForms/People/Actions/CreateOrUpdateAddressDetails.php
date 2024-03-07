<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Actions;

use App\ApplicationForms\Actions\SaveAddressForOccupancy;
use App\ApplicationForms\Actions\SaveAssetForOccupancy;
use App\ApplicationForms\Actions\SaveExpenseForOccupancy;
use App\ApplicationForms\Actions\SaveLiabilityForOccupancy;
use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\ApplicationForms\Data\Models\UpdateAssetData;
use App\ApplicationForms\Data\Models\UpdateExpenseData;
use App\ApplicationForms\Data\Models\UpdateLiabilityData;
use App\ApplicationForms\Data\Models\UpdateOccupancyData;
use App\ApplicationForms\People\Requests\UpdateAddressRequest;
use App\Models\Application\Application;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;

class CreateOrUpdateAddressDetails
{
    public function __construct(
        private SaveAddressForOccupancy $saveAddress,
        private SaveAssetForOccupancy $saveAsset,
        private SaveExpenseForOccupancy $saveExpense,
        private SaveLiabilityForOccupancy $saveLiability,
    ) {
    }

    public function __invoke(
        UpdateAddressRequest $request,
        Application $application,
        Person $person,
        Occupancy $occupancy = null,
    ): Occupancy {
        $occupancy = $this->prepareOccupancy(
            $occupancy,
            $person,
            $application,
            $request
        );

        $this->saveAddress->__invoke(
            $occupancy,
            UpdateAddressData::from($request)
        );

        $asset = $this->saveAsset->__invoke(
            $occupancy,
            $person,
            UpdateAssetData::from($request)
        );

        $this->saveExpense->__invoke(
            $occupancy,
            $person,
            $asset,
            UpdateExpenseData::from($request)
        );

        $this->saveLiability->__invoke(
            $occupancy,
            $person,
            $asset,
            UpdateLiabilityData::from($request)
        );

        return $occupancy->refresh();
    }

    private function prepareOccupancy(
        ?Occupancy $occupancy,
        Person $person,
        Application $application,
        UpdateAddressRequest $request,
    ): Occupancy {
        $occupancy = $occupancy ?: Occupancy::create();
        $occupancy
            ->person()->associate($person)
            ->application()->associate($application)
            ->save();
        $occupancy->update(UpdateOccupancyData::from($request)->toArray());

        return $occupancy->load([
            'application',
            'person.application',
            'address.assets.liabilities',
            'address.assets.expenses',
        ]);
    }
}
