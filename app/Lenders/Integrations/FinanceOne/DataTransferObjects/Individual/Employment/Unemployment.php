<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment;

use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use Spatie\DataTransferObject\DataTransferObject;

abstract class Unemployment extends DataTransferObject
{
    public int $duration;

    public string $notes;

    public ?CarbonInterface $endDate;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'endDate' => $parameters['endDate'] ? Date::parse($parameters['endDate']) : null,
        ]));
    }

    public function toArray(): array
    {
        return array_merge(array_of_strings(parent::toArray(), except: [
            'duration',
            'endDate',
        ]), [
            'endDate' => $this->endDate?->format('Y-m-d'),
        ]);
    }
}
