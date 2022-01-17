<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use DateTime;
use Spatie\DataTransferObject\DataTransferObject;

class ASICOrganisationDetailsItem extends DataTransferObject
{
    use ParsesDates;

    public string $DocumentNum;

    public string $OrganisationName;

    public DateTime $StartDate;

    public DateTime $NameStartDate;

    public string $CompanyStatus;

    public string $CompanyType;

    public string $CompanyClass;

    public string $CompanySubClass;

    public string $IsDisclosingEntity;

    public function __construct(array $parameters)
    {
        $parameters['StartDate'] = $this->parseDate(data_get($parameters, 'StartDate'));
        $parameters['NameStartDate'] = $this->parseDate(data_get($parameters, 'NameStartDate'));

        parent::__construct($parameters);
    }
}
