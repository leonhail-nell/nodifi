<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Concerns\Enum\ResolvesEnum;
use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Purchase;
use App\Nodifi\ModelStore;
use App\Nodifi\Money\Money;

final class ITandAVFinancedGoodType extends FinancedGoodType
{
    use ResolvesEnum;

    public ?string $assetCondition;

    public ?Enum\ITandAVFinancedGood\SubFinancedGoodType $subFinancedGoodType;

    public static function fromPurchase(Purchase $purchase): static
    {
        return new self([
            'kind_id' => $purchase->kind_id,
            'UniqueID' => ModelStore::remember($purchase),
            'GSTInclusive' => YesNo::Yes,
            'assetCondition' => Enum\Condition::fromNodifi($purchase->condition)?->value,
            'assetDesc' => $purchase->description,
            'condition' => Enum\Condition::fromNodifi($purchase->condition),
            'deposit' => Money::make($purchase->cash_deposit),
            'make' => $purchase->make,
            'model' => $purchase->model,
            'ownership' => OwnershipType::fromPurchase($purchase),
            'quantity' => 1,
            'supplierName' => $purchase->vendor_name,
            'supplierType' => Enum\SupplierType::fromNodifi($purchase->application->loan->sale_type),
            'value' => $value = Money::make($purchase->purchase_price),
            'GST' => $value->dividedBy(11),
            'variant' => $purchase->variant,
            'year' => $purchase->year_of_manufacture,
        ]);
    }

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
