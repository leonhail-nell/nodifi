<?php

namespace App\Nodifi\SimpleKyc\Resources\Response;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\DataTransferObject;

class ASICAddress extends DataTransferObject
{
    use ParsesDates;

    public ?string $AddressType;

    public ?string $CareOf;

    public ?string $UnformattedAddress;

    public ?string $City;

    public ?string $State;

    public ?string $Postcode;

    public ?CarbonInterface $StartDate;

    public $Address;

    public function __construct(array $parameters)
    {
        $parameters['StartDate'] = $this->parseDateArray(data_get($parameters, 'StartDate', []));

        parent::__construct($parameters);
    }
}
