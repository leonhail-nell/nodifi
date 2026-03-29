<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self financeUnderContract()
 * @method static self payUpfront()
 * @method static bool isFinanceUnderContract(int|string $value = null)
 * @method static bool isPayUpfront(int|string $value = null)
 */
class FeePaymentReference extends Enum
{
    /**
     * @return array<string, string>
     */
    protected static function labels(): array
    {
        return array_map('strval', static::values());
    }

    protected static function values(): array
    {
        return [
            'financeUnderContract' => 'finance_under_contract',
            'payUpfront' => 'pay_upfront',
        ];
    }
}
