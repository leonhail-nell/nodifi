<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Asset;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\Macquarie\Enum\BodyType;
use App\Models\Application\Purchase;
use App\Nodifi\Money\Money;
use Spatie\DataTransferObject\DataTransferObject;

final class MotorVehicle extends DataTransferObject
{
    public ?BodyType $bodyType;

    public ?string $engineNum;

    public ?string $make;

    public ?string $model;

    public ?string $registrationNum;

    public Money $retailValue;

    public ?string $nvic;

    public ?int $odometerReading;

    public bool $useGlassesFlag;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'retailValue' => Money::make($parameters['retailValue']),
        ]));
    }

    public static function fromPurchase(Purchase $purchase): self
    {
        return new self([
            'bodyType' => $purchase->lender->macquarie->bodyType,
            'engineNum' => $purchase->engine_number,
            'make' => $purchase->make,
            'model' => $purchase->model,
            'registrationNum' => $purchase->registration_number,
            'retailValue' => $purchase->retail_value,
            'nvic' => $purchase->nvic,
            'odometerReading' => $purchase->odometer,
            'useGlassesFlag' => filled($purchase->nvic),
        ]);
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(array_merge(
            array_of_strings(parent::toArray(), except: [
                'retailValue',
                'odometerReading',
                'useGlassesFlag',
            ]),
            ['retailValue' => $this->retailValue->toDecimal()]
        ), 'snake');
    }
}
