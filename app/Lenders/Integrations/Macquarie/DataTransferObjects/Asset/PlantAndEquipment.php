<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Asset;

use App\Http\Helpers\DataHelpers;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;
use App\Nodifi\Money\Money;
use Spatie\DataTransferObject\DataTransferObject;

final class PlantAndEquipment extends DataTransferObject
{
    public ?string $modelNum;

    public ?PurchaseKind $description;

    public ?Money $valuation;

    public ?string $serialNum;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'valuation' => Money::make($parameters['valuation']),
            'description' => PurchaseKind::tryFrom($parameters['description']),
        ]));
    }

    public static function fromPurchase(Purchase $purchase): self
    {
        return new self([
            'modelNum' => $purchase->model,
            'description' => $purchase->purchase_kind,
            'valuation' => $purchase->purchase_price,
            'serialNum' => $purchase->serial_number,
        ]);
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(array_merge(parent::toArray(), [
            'valuation' => $this->valuation->toDecimal(),
        ]), 'snake');
    }
}
