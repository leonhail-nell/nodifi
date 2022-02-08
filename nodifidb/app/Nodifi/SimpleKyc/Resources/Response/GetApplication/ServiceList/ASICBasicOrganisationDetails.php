<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ASICBasicOrganisationDetails extends FlexibleDataTransferObject
{
    use ParsesDates;

    public string $OrganisationName;

    public string $OrganisationHeadingType;

    public string $CompanyNum;

    public ?string $ABN;

    public string $RegIncorpIn;

    public ?string $PreviousStateNo;

    public CarbonInterface $RegIncorpDate;

    public ?string $GovernanceType;

    public CarbonInterface $ExtractDate;

    public ?CarbonInterface $ReviewDate;

    public function __construct(array $parameters)
    {
        $parameters['RegIncorpDate'] = $this->parseDateArray(data_get($parameters, 'RegIncorpDate', []));
        $parameters['ExtractDate'] = $this->parseDateArray(data_get($parameters, 'ExtractDate', []));
        $parameters['ReviewDate'] = $this->parseDateArray(data_get($parameters, 'ReviewDate', []));

        parent::__construct($parameters);
    }
}
