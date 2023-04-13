<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\ABRPayloadSearchResults;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class DgrFund extends FlexibleDataTransferObject
{
    use ParsesDates;

    public DgrFundName $dgrFundName;

    public CarbonInterface $endorsedFrom;

    public CarbonInterface $endorsedTo;

    public string $itemNumber;

    public function __construct(array $parameters)
    {
        $parameters['endorsedFrom'] = $this->parseDate(data_get($parameters, 'endorsedFrom'));
        $parameters['endorsedTo'] = $this->parseDate(data_get($parameters, 'endorsedTo'));

        parent::__construct($parameters);
    }
}
