<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class OfficerRoles extends FlexibleDataTransferObject
{
    use ParsesDates;

    public string $name;

    public string $officerRole;

    public string $residentialAddress;

    public ?CarbonInterface $dateOfBirth;

    public string $placeOfBirth;

    public ?CarbonInterface $appointedDate;

    public string $source;

    public function __construct(array $parameters)
    {
        $parameters['dateOfBirth'] = $this->parseDate(data_get($parameters, 'dateOfBirth'), 'd M Y');
        $parameters['appointedDate'] = $this->parseDate(data_get($parameters, 'appointedDate'), 'd M Y');

        parent::__construct($parameters);
    }
}
