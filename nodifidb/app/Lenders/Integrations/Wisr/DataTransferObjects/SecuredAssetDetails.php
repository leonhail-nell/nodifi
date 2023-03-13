<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects;

use App\Models\Application\Purchase;
use App\Nodifi\Enum\Values\Lookups\Wisr\SaleType;
use App\Nodifi\Enum\Values\Lookups\Wisr\State;
use App\Nodifi\Enum\Values\Lookups\Wisr\VehicleCondition;
use Illuminate\Support\Facades\Date;
use Spatie\DataTransferObject\DataTransferObject;

final class SecuredAssetDetails extends DataTransferObject
{
    public ?int $approximateAge;

    public ?VehicleCondition $condition;

    public ?bool $isKnown;

    public ?int $odometerReading;

    public ?string $registrationPlate;

    public ?State $registrationState;

    public ?SaleType $saleType;

    public ?string $vin;

    public ?int $yearOfManufacture;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'condition' => VehicleCondition::tryFrom($parameters['condition'] ?? null),
            'registrationState' => State::tryFrom($parameters['registrationState'] ?? null),
            'saleType' => SaleType::tryFrom($parameters['saleType'] ?? null),
        ]));
    }

    public static function fromModel(?Purchase $purchase): ?self
    {
        if (is_null($purchase)) {
            return null;
        }

        if (! $purchase->application->loan->isSecured()) {
            return null;
        }

        return new static([
            'approximateAge' => static::approximateAge($purchase->year_of_manufacture),
            'condition' => VehicleCondition::from($purchase->condition),
            'isKnown' => filter_var($purchase->vendor_known, FILTER_VALIDATE_BOOLEAN),
            'odometerReading' => $purchase->odometer,
            'registrationPlate' => $purchase->registration_number,
            'registrationState' => State::fromNodifi($purchase->registration_state),
            'saleType' => SaleType::fromNodifi($purchase->application->loan->sale_type),
            'vin' => $purchase->vin,
            'yearOfManufacture' => $purchase->year_of_manufacture,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'condition' => (string) $this->condition,
            'registrationState' => (string) $this->registrationState,
            'saleType' => (string) $this->saleType,
        ]);
    }

    private static function approximateAge(int $yearOfManufacture): int
    {
        return Date::parse("01-01-{$yearOfManufacture}")->diffInYears();
    }
}
