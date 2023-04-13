<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Source extends FlexibleDataTransferObject
{
    use ParsesDates;

    public string $source;

    public ?CarbonInterface $extractDate;

    public string $status;

    public function __construct(array $parameters)
    {
        parent::__construct([
            'extractDate' => $this->parseDate(data_get($parameters, 'extractDate'), 'd-m-Y'),
        ] + $parameters);
    }
}
