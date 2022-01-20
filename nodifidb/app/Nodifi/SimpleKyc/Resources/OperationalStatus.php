<?php

namespace App\Nodifi\SimpleKyc\Resources;

use App\Nodifi\SimpleKyc\Concerns\ParsesDates;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\DataTransferObject;

class OperationalStatus extends DataTransferObject
{
    use ParsesDates;

    public const COMPLETE = 'complete';

    public string $item;

    public string $status;

    public ?CarbonInterface $dateTime;

    public function __construct(array $parameters)
    {
        $parameters['dateTime'] = $this->parseDate(data_get($parameters, 'dateTime'));

        parent::__construct($parameters);
    }

    public function isComplete(): bool
    {
        return $this->status === self::COMPLETE;
    }
}
