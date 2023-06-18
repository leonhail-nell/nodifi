<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Security;

use Spatie\DataTransferObject\DataTransferObject;

abstract class Vehicle extends DataTransferObject
{
    public ?string $make;

    public ?string $model;

    public int $year;

    public bool $hasOdometer;

    public ?int $odometer;

    public bool $isUnderFinance;

    public ?string $nvic;

    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), except: [
            'year',
            'hasOdometer',
            'odometer',
            'isUnderFinance',
            'nvic',
        ]);
    }
}
