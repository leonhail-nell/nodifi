<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use App\Nodifi\SimpleKyc\Resources\Response\ASICAddress;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ASICOfficerRole extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?string $OfficerRole;

    public ?string $OrganisationHeadingType;

    public ?string $CompanyNum;

    public ?string $OrganisationName;

    public ?string $FirstName;

    public ?string $OtherNames;

    public ?string $Surname;

    public ?CarbonInterface $DateOfBirth;

    public ?string $BirthLocation;

    public ?string $BirthState;

    public ?CarbonInterface $DateAppointed;

    public ?ASICAddress $Address;

    public function __construct(array $parameters)
    {
        $parameters['DateOfBirth'] = $this->parseDateArray(data_get($parameters, 'DateOfBirth', []));
        $parameters['DateAppointed'] = $this->parseDateArray(data_get($parameters, 'DateAppointed', []));

        parent::__construct($parameters);
    }
}
