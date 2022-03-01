<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Sources extends FlexibleDataTransferObject
{
    use ParsesDates;

    public string $source;

    public ?CarbonInterface $extractDate;

    public string $status;

    public function __construct(array $parameters)
    {
        $parameters['extractDate'] = $this->parseDate(data_get($parameters, 'extractDate'), 'd M Y');

        parent::__construct($parameters);
    }
}
