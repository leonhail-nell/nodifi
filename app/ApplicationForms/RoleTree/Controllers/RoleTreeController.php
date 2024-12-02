<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\Actions\SaveAddressForBusiness;
use App\ApplicationForms\Actions\SaveAddressForOccupancy;
use App\ApplicationForms\Actions\SaveBusinessForApplication;
use App\ApplicationForms\Actions\SaveOccupancyForPerson;
use App\ApplicationForms\Actions\SavePersonForApplication;
use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\ApplicationForms\Data\Models\UpdateBusinessData;
use App\ApplicationForms\Data\Models\UpdateOccupancyData;
use App\ApplicationForms\Data\Models\UpdatePersonData;
use App\ApplicationForms\RoleTree\Requests\AddBusinessToRoleTreeRequest;
use App\ApplicationForms\RoleTree\Requests\AddIndividualEntityToRoleTreeRequest;
use App\ApplicationForms\RoleTree\Requests\AddPersonToRoleTreeRequest;
use App\ApplicationForms\RoleTree\Requests\AddSpvToRoleTreeRequest;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\OccupancySituation;

abstract class RoleTreeController
{
    public function __construct(
        private SaveBusinessForApplication $saveBusiness,
        private SavePersonForApplication $savePerson,
        private SaveOccupancyForPerson $saveOccupancy,
        private SaveAddressForBusiness $saveAddressForBusiness,
        private SaveAddressForOccupancy $saveAddressForOccupancy,
    ) {}

    protected function savePersonFromRequest(
        Application $application,
        AddPersonToRoleTreeRequest|AddIndividualEntityToRoleTreeRequest $request,
        ?Person $person = null,
    ): Person {
        $person = $this->savePerson->__invoke(
            $application,
            UpdatePersonData::from($request),
            $person
        );

        if (filled($person->current_address) || $request->hasAddress()) {
            $occupancy = $this->saveOccupancy->__invoke(
                occupancy: $person->occupancies->first->isCurrent(),
                application: $application,
                person: $person,
                occupancyData: UpdateOccupancyData::defaultOptional([
                    'occupancy_situation' => OccupancySituation::current(),
                ])
            );

            $this->saveAddressForOccupancy->__invoke(
                $occupancy,
                UpdateAddressData::from($request),
            );
        }

        return $person;
    }

    protected function saveBusinessFromRequest(
        Application $application,
        AddBusinessToRoleTreeRequest|AddSpvToRoleTreeRequest $request,
        ?Business $business = null,
    ): Business {
        $business = $this->saveBusiness->__invoke(
            $application,
            UpdateBusinessData::from($request),
            $business
        );

        $this->saveAddressForBusiness->__invoke(
            $business,
            UpdateAddressData::from($request),
            $business->current_address
        );

        return $business;
    }
}
