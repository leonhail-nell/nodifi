<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use DateTime;
use Spatie\DataTransferObject\DataTransferObject;

class Sources extends DataTransferObject
{
    use ParsesDates;

    public string $source;

    public ?DateTime $extractDate;

    public string $status;

    public function __construct(array $parameters)
    {
        $parameters['extractDate'] = $this->parseDate(data_get($parameters, 'extractDate'), 'd M Y');

        parent::__construct($parameters);
    }
}
