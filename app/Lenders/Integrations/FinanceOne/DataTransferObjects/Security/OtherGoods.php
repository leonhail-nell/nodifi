<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Security;

use App\Models\Application\Purchase;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;
use Spatie\DataTransferObject\DataTransferObject;

final class OtherGoods extends DataTransferObject
{
    public string $description;

    public bool $isUnderFinance;

    public static function fromPurchase(Purchase $purchase): ?self
    {
        return new self([
            'description' => PurchaseKind::tryFrom($purchase->kind_id)->label,
            'isUnderFinance' => boolval($purchase->payout_amount > 0),
        ]);
    }

    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), except: [
            'isUnderFinance',
        ]);
    }
}
