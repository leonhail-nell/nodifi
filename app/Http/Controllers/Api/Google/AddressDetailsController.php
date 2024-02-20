<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Google;

use App\Google\Actions\GetAddressDetails;
use App\Google\Data\AutocompleteAddress;
use App\Google\Requests\AddressDetailsRequest;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class AddressDetailsController
{
    #[Operation('Get Address Details')]
    #[Tag('Address Search')]
    #[Request(AddressDetailsRequest::class)]
    #[Response(AutocompleteAddress::class)]
    public function __invoke(
        AddressDetailsRequest $request,
        GetAddressDetails $getAddressDetails,
    ) {
        return AutocompleteAddress::fromPlace(
            $getAddressDetails($request->input('placeId'))
        );
    }
}
