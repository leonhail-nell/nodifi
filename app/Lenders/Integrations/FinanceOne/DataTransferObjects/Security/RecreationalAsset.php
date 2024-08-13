<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Security;

use App\Lenders\Integrations\FinanceOne\Enum\RecreationalAssetType;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;

final class RecreationalAsset extends Vehicle
{
    public RecreationalAssetType $recreationalAssetType;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'recreationalAssetType' => RecreationalAssetType::tryFrom($parameters['recreationalAssetType']),
        ]));
    }

    public static function fromPurchase(Purchase $purchase): ?self
    {
        return new self([
            'recreationalAssetType' => RecreationalAssetType::fromNodifi(PurchaseKind::tryFrom($purchase->kind_id)),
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
            'recreationalAssetType' => (string) $this->recreationalAssetType,
        ]);
    }
}
