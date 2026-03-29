<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\ApplicationForms\AssetsAndLiabilities\Http\Requests\SaveInvestmentPropertyRequest;
use App\ApplicationForms\AssetsAndLiabilities\Http\Requests\SaveOwnerOccupiedPropertyRequest;
use App\ApplicationForms\Businesses\Requests\UpdateBusinessRequest;
use App\ApplicationForms\Enquiry\Requests\UpdateKeyContactRequest;
use App\ApplicationForms\People\Requests\UpdateAddressRequest;
use App\ApplicationForms\People\Requests\UpdateBusinessDetailsRequest;
use App\ApplicationForms\RoleTree\Requests\AddBusinessToRoleTreeRequest;
use App\ApplicationForms\RoleTree\Requests\AddIndividualEntityToRoleTreeRequest;
use App\ApplicationForms\RoleTree\Requests\AddPersonToRoleTreeRequest;
use App\ApplicationForms\RoleTree\Requests\AddSpvToRoleTreeRequest;
use App\Data\Data;
use App\Enablement\Http\Requests\SaveSecurityRequest;
use Spatie\LaravelData\Optional;

class UpdateAddressData extends Data
{
    public function __construct(
        public Optional|string|null $street_number,
        public Optional|string|null $street_name,
        public Optional|string|null $street_type,
        public Optional|string|null $suburb,
        public Optional|string|null $state,
        public Optional|string|null $postcode,
        public Optional|string|null $country,
    ) {}

    public static function fromUpdateAddressRequest(
        UpdateBusinessDetailsRequest
        |UpdateBusinessRequest
        |AddBusinessToRoleTreeRequest
        |UpdateAddressRequest
        |AddSpvToRoleTreeRequest
        |SaveOwnerOccupiedPropertyRequest
        |SaveSecurityRequest
        |SaveInvestmentPropertyRequest $request,
    ): self {
        return new self(
            street_number: $request->optional('address.streetNumber'),
            street_name: $request->optional('address.streetName'),
            street_type: $request->optional('address.streetType'),
            suburb: $request->optional('address.suburb'),
            postcode: $request->optional('address.postcode'),
            state: $request->optional('address.state'),
            country: $request->optional('address.country')
        );
    }

    public static function fromPropertyAddressRequest(SaveSecurityRequest $request): self
    {
        return new self(
            street_number: $request->optional('propertyAddress.streetNumber'),
            street_name: $request->optional('propertyAddress.streetName'),
            street_type: $request->optional('propertyAddress.streetType'),
            suburb: $request->optional('propertyAddress.suburb'),
            postcode: $request->optional('propertyAddress.postcode'),
            state: $request->optional('propertyAddress.state'),
            country: $request->optional('propertyAddress.country')
        );
    }

    public static function fromPersonalDetailsRequest(
        AddPersonToRoleTreeRequest
        |AddIndividualEntityToRoleTreeRequest
        |UpdateKeyContactRequest $request,
    ): self {
        return new self(
            street_number: $request->optional('personalDetails.address.streetNumber'),
            street_name: $request->optional('personalDetails.address.streetName'),
            street_type: $request->optional('personalDetails.address.streetType'),
            suburb: $request->optional('personalDetails.address.suburb'),
            postcode: $request->optional('personalDetails.address.postcode'),
            state: $request->optional('personalDetails.address.state'),
            country: $request->optional('personalDetails.address.country')
        );
    }
}
