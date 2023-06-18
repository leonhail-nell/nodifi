<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Security;

use App\Lenders\Integrations\FinanceOne\Enum\MotorBikeType;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;

final class MotorBike extends Vehicle
{
    public MotorBikeType $motorBikeType;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'motorBikeType' => MotorBikeType::tryFrom($parameters['motorBikeType']),
        ]));
    }

    public static function fromPurchase(Purchase $purchase): ?self
    {
        return new self([
            'motorBikeType' => MotorBikeType::fromNodifi(PurchaseKind::tryFrom($purchase->kind_id)),
            'make' => $purchase->make,
            'model' => $purchase->model,
            'year' => $purchase->year_of_manufacture,
            'hasOdometer' => boolval($purchase->odometer > 0),
            'isUnderFinance' => boolval($purchase->payout_amount > 0),
            'nvic' => $purchase->nvic,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'motorBikeType' => (string) $this->motorBikeType,
        ]);
    }
}
