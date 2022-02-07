<?php

namespace App\Nodifi\SimpleKyc\Resources\Response;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Illuminate\Support\Arr;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ASICAddress extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?string $AddressType;

    public ?string $CareOf;

    public ?string $UnformattedAddress;

    public ?string $City;

    public ?string $State;

    public ?string $Postcode;

    public ?CarbonInterface $StartDate;

    public function __construct(array $parameters)
    {
        $parameters['StartDate'] = $this->parseDateArray(data_get($parameters, 'StartDate', []));

        // Sometimes the address properties are contained within an Address object,
        // which is under a parent object and alongside the StartDate property.
        if (Arr::has($parameters, 'Address')) {
            $parameters = array_merge($parameters, $parameters['Address']);

            unset($parameters['Address']);
        }

        parent::__construct($parameters);
    }
}
