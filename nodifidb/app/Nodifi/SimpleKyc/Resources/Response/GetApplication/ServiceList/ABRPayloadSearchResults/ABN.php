<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\ABRPayloadSearchResults;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\DataTransferObject;

class ABN extends DataTransferObject
{
    use ParsesDates;

    public ?string $identifierValue;

    public ?string $isCurrentIndicator;

    public ?string $replacedIdentifierValue;

    public ?CarbonInterface $replacedFrom;

    public function __construct(array $parameters)
    {
        $parameters['replacedFrom'] = $this->parseDate(data_get($parameters, 'replacedFrom'));

        parent::__construct($parameters);
    }
}
