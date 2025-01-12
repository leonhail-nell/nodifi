<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Google;

use App\Google\Actions\GetAddressDetails;
use App\Google\Data\AutocompleteAddress;
use App\Google\Requests\AddressDetailsRequest;

class AddressDetailsController
{
    public function __invoke(
        AddressDetailsRequest $request,
        GetAddressDetails $getAddressDetails,
    ) {
        return AutocompleteAddress::fromPlace(
            $getAddressDetails($request->input('placeId'))
        );
    }
}
