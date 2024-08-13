<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Security;

use App\Lenders\Integrations\FinanceOne\Enum\WaterCraftType;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;
use Spatie\DataTransferObject\DataTransferObject;

final class Watercraft extends DataTransferObject
{
    public WaterCraftType $watercraftType;

    public string $make;

    public string $model;

    public int $year;

    public bool $isUnderFinance;

    public string $hin;

    public static function fromPurchase(Purchase $purchase): ?self
    {
        return new self([
            'watercraftType' => WaterCraftType::fromNodifi(PurchaseKind::tryFrom($purchase->kind_id)) ?? $purchase->lender->financeOne?->watercraftType,
            'make' => $purchase->make,
            'model' => $purchase->model,
            'year' => $purchase->year_of_manufacture,
            'isUnderFinance' => (bool) ($purchase->payout_amount > 0),
            'hin' => $purchase->hin,
        ]);
    }

    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), except: [
            'year',
            'isUnderFinance',
        ]);
    }
}
