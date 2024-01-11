<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Liability;
use Spatie\Enum\Enum;

/**
 * @method static self creditCard()
 * @method static self overdraft()
 * @method static self storeCard()
 * @method static bool isCreditCard(int|string $value = null)
 * @method static bool isOverdraft(int|string $value = null)
 * @method static bool isStorCard(int|string $value = null)
 */
class CreditFacility extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            Liability::creditCard()->value => static::creditCard()->value,
            Liability::overdraft()->value => static::overdraft()->value,
            Liability::fuelCard()->value => static::storeCard()->value,
            Liability::storeCard()->value => static::storeCard()->value,
            Liability::lineOfCreditUnsecured()->value => static::creditCard()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return Liability::class;
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'creditCard' => 'credit_card',
            'overdraft' => 'overdraft',
            'storeCard' => 'store_card',
        ];
    }
}
