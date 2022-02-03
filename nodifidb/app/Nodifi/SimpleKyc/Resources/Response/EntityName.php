<?php

namespace App\Nodifi\SimpleKyc\Resources\Response;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Spatie\DataTransferObject\DataTransferObject;

class EntityName extends DataTransferObject
{
    use ParsesDates;

    public ?string $organisationName;

    public function __construct(array $parameters)
    {
        $parameters['effectiveFrom'] = $this->parseDate(data_get($parameters, 'effectiveFrom'));
        $parameters['effectiveTo'] = $this->parseDate(data_get($parameters, 'effectiveTo'));

        parent::__construct($parameters);
    }
}
