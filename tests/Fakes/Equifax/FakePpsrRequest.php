<?php

declare(strict_types=1);

namespace Tests\Fakes\Equifax;

use App\Equifax\Enums\CollateralClass;
use App\Equifax\Enums\SearchMethod;
use App\Equifax\Enums\SerialNumberType;
use App\Equifax\Requests\PpsrFormRequest;

class FakePpsrRequest extends PpsrFormRequest
{
    public function __construct(array $attributes = [])
    {
        parent::__construct(
            request: array_merge([
                'validateVIN' => false,
                'customersRequestMessageId' => '123',
                'searchTerm' => 'test-serial-number',
                'numberType' => SerialNumberType::MotorVehicleManufacturersNumber->value,
                'searchMethod' => SearchMethod::SerialNumber->value,
                'collateralClass' => CollateralClass::MotorVehicle->value,
            ], $attributes));

        $this->setMethod('POST');
    }
}
