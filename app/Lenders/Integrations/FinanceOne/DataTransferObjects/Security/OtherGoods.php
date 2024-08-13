<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Security;

use App\Models\Application\Purchase;
use Spatie\DataTransferObject\DataTransferObject;

final class OtherGoods extends DataTransferObject
{
    public string $description;

    public bool $isUnderFinance;

    public static function fromPurchase(Purchase $purchase): ?self
    {
        return new self([
            'description' => $purchase->formatted_description,
            'isUnderFinance' => (bool) ($purchase->payout_amount > 0),
        ]);
    }

    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), except: [
            'isUnderFinance',
        ]);
    }
}
