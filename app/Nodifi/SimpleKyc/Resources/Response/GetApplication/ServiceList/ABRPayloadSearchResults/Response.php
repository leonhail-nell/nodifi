<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\ABRPayloadSearchResults;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Response extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?string $usageStatement;

    public CarbonInterface $dateRegisterLastUpdated;

    public CarbonInterface $dateTimeRetrieved;

    public ?BusinessEntity201408 $businessEntity201408;

    public ?Exception $exception;

    public function __construct(array $parameters)
    {
        $parameters['dateRegisterLastUpdated'] = $this->parseDate(data_get($parameters, 'dateRegisterLastUpdated'));
        $parameters['dateTimeRetrieved'] = $this->parseDate(data_get($parameters, 'dateTimeRetrieved'));

        parent::__construct($parameters);
    }
}
