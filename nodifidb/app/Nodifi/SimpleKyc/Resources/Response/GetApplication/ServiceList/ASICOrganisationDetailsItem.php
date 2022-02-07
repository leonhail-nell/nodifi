<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ASICOrganisationDetailsItem extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?string $DocumentNum;

    public string $OrganisationName;

    public CarbonInterface $StartDate;

    public CarbonInterface $NameStartDate;

    public string $CompanyStatus;

    public string $CompanyType;

    public string $CompanyClass;

    public string $CompanySubClass;

    public string $IsDisclosingEntity;

    public function __construct(array $parameters)
    {
        $parameters['StartDate'] = $this->parseDateArray(data_get($parameters, 'StartDate'));
        $parameters['NameStartDate'] = $this->parseDateArray(data_get($parameters, 'NameStartDate'));

        parent::__construct($parameters);
    }
}
