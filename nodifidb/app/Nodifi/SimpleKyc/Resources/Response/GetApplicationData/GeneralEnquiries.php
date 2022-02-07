<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class GeneralEnquiries extends FlexibleDataTransferObject
{
    use ParsesDates;

    public string $name;

    public string $type;

    public string $amountAud;

    public ?CarbonInterface $date;

    public function __construct(array $parameters)
    {
        $parameters['date'] = $this->parseDate(data_get($parameters, 'date'), 'd M Y');

        parent::__construct($parameters);
    }
}
