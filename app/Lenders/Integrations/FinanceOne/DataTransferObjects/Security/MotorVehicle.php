<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Security;

use App\Lenders\Integrations\FinanceOne\Enum\MotorVehicleType;
use App\Models\Application\Purchase;

final class MotorVehicle extends Vehicle
{
    public MotorVehicleType $motorVehicleType;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'motorVehicleType' => MotorVehicleType::tryFrom($parameters['motorVehicleType']),
        ]));
    }

    public static function fromPurchase(Purchase $purchase): ?self
    {
        return new self([
            'motorVehicleType' => MotorVehicleType::tryFrom($purchase->body_type),
            'make' => $purchase->make,
            'model' => $purchase->model,
            'year' => $purchase->year_of_manufacture,
            'hasOdometer' => (bool) ($purchase->odometer > 0),
            'isUnderFinance' => (bool) ($purchase->payout_amount > 0),
            'nvic' => $purchase->nvic,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'motorVehicleType' => (string) $this->motorVehicleType,
        ]);
    }
}
