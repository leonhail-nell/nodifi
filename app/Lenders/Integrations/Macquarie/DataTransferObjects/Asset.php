<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Asset\MotorVehicle;
use App\Lenders\Integrations\Macquarie\DataTransferObjects\Asset\PlantAndEquipment;
use App\Models\Application\Purchase;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;
use Spatie\DataTransferObject\DataTransferObject;

final class Asset extends DataTransferObject
{
    public Money $assetCost;

    public int $yearOfManufacture;

    public ?MotorVehicle $motorVehicle;

    public ?PlantAndEquipment $plantAndEquipment;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'assetCost' => Money::make($parameters['assetCost']),
        ]));
    }

    public static function fromPurchase(Purchase $purchase): self
    {
        return new self([
            'assetCost' => $purchase->purchase_price,
            'yearOfManufacture' => $purchase->year_of_manufacture,
            'motorVehicle' => ($purchase->isMotorHeavyVehicle()) ? MotorVehicle::fromPurchase($purchase) : null,
            'plantAndEquipment' => ($purchase->isOtherEquipment()) ? PlantAndEquipment::fromPurchase($purchase) : null,
        ]);
    }

    public function toArray(): array
    {
        return collect(
            DataHelpers::arrayKeysToCase(array_merge(parent::toArray(), [
                'assetCost' => $this->assetCost->toDecimal(),
            ]), 'snake')
        )
            ->unless(empty($this->motorVehicle), fn (Collection $fields) => $fields->except('plant_and_equipment'))
            ->unless(empty($this->plantAndEquipment), fn (Collection $fields) => $fields->except('motor_vehicle'))
            ->toArray();
    }
}
