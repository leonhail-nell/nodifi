<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class AbrEntity extends FlexibleDataTransferObject
{
    use ParsesDates;

    public string $abn;

    public string $entityName;

    public string $entityType;

    public CarbonInterface $effectiveDate;

    public function __construct(array $parameters)
    {
        $parameters['effectiveDate'] = $this->parseDate(data_get($parameters, 'effectiveDate'));

        parent::__construct($parameters);
    }
}
