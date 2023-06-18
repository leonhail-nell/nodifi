<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Residential;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Address as CommonAddress;
use App\Lenders\Integrations\FinanceOne\Enum\ResidentialStatus;
use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;

abstract class Address extends DataTransferObject
{
    public int $duration;

    public CommonAddress $address;

    public ResidentialStatus $status;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'status' => ResidentialStatus::from($parameters['status']),
        ]));
    }

    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), except: [
            'duration',
            'address',
        ]);
    }
}
