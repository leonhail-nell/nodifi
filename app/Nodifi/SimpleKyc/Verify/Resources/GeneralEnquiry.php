<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class GeneralEnquiry extends FlexibleDataTransferObject
{
    use ParsesDates;

    public string $name;

    public $type;

    public string $amountAud;

    public CarbonInterface $date;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'date' => $this->parseDate(data_get($parameters, 'date'), 'd-m-Y'),
        ] + $parameters);
    }
}
