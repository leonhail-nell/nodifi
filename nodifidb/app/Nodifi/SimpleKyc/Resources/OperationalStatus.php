<?php

namespace App\Nodifi\SimpleKyc\Resources;

use DateTime;
use Illuminate\Support\Carbon;
use Spatie\DataTransferObject\DataTransferObject;

class OperationalStatus extends DataTransferObject
{
    public const COMPLETE = 'complete';

    public string $item;

    public string $status;

    public DateTime $dateTime;

    public function __construct(array $params)
    {
        return parent::__construct(array_merge($params, [
            'dateTime' => Carbon::parse(data_get($params, 'dateTime')),
        ]));
    }

    public function isComplete(): bool
    {
        return $this->status === self::COMPLETE;
    }
}
