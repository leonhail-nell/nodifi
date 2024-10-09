<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Actions;

use App\ApplicationForms\Actions\SaveAddressForOccupancy;
use App\ApplicationForms\Actions\SaveAssetForOccupancy;
use App\ApplicationForms\Actions\SaveExpenseForOccupancy;
use App\ApplicationForms\Actions\SaveLiabilityForOccupancy;
use App\ApplicationForms\Actions\SaveOccupancyForPerson;
use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\ApplicationForms\Data\Models\UpdateAssetData;
use App\ApplicationForms\Data\Models\UpdateExpenseData;
use App\ApplicationForms\Data\Models\UpdateLiabilityData;
use App\ApplicationForms\Data\Models\UpdateOccupancyData;
use App\ApplicationForms\People\Requests\UpdateAddressRequest;
use App\Models\Application\Application;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Support\FinancialObjects\FinancialObject;

class CreateOrUpdateAddressDetails
{
    public function __construct(
        private SaveAddressForOccupancy $saveAddress,
        private SaveAssetForOccupancy $saveAsset,
        private SaveExpenseForOccupancy $saveExpense,
        private SaveLiabilityForOccupancy $saveLiability,
        private SaveOccupancyForPerson $saveOccupancy,
    ) {}

    public function __invoke(
        UpdateAddressRequest $request,
        Application $application,
        Person $person,
        ?Occupancy $occupancy = null,
    ): Occupancy {
        $occupancy = $this->saveOccupancy->__invoke(
            occupancy: $occupancy,
            person: $person,
            application: $application,
            occupancyData: UpdateOccupancyData::from($request)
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

        $liability = $this->saveLiability->__invoke(
            $occupancy,
            $person,
            $asset,
            UpdateLiabilityData::from($request)
        );

        $expense = $this->saveExpense->__invoke(
            $occupancy,
            $person,
            UpdateExpenseData::from($request)
        );

        if ($occupancy->isCurrent() && ResidentialSituation::whenFilled($occupancy->residential_situation)?->isMortgageOwnerOccupied()) {
            FinancialObject::from($asset)
                ->addLiability(
                    liability: $liability,
                    attachedExpense: $expense
                )
                ->attachParty($person)
                ->attachAddress($occupancy->address)
                ->attachApplication($application);
        }

        return $occupancy->refresh();
    }
}
