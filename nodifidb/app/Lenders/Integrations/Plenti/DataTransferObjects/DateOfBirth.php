<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\DataTransferObjects;

use Carbon\CarbonInterface;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Date;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class DateOfBirth extends FlexibleDataTransferObject
{
    public CarbonInterface $isoString;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'isoString' => Date::parse(Arr::get($parameters, 'isoString')),
        ]));
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'isoString' => $this->isoString->format('Y-m-d\TH:i:s'),
        ]);
    }
}
