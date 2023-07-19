<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\Frequency;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self fortnightly()
 * @method static self monthly()
 * @method static self quarterly()
 * @method static self semiAnnually()
 * @method static self annually()
 * @method static bool isFortnightly(int|string $value = null)
 * @method static bool isMonthly(int|string $value = null)
 * @method static bool isQuarterly(int|string $value = null)
 * @method static bool isSemiAnnually(int|string $value = null)
 * @method static bool isAnnually(int|string $value = null)
 */
class PaymentFrequency extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            Frequency::monthly()->value => static::monthly()->value,
            Frequency::fortnightly()->value => static::fortnightly()->value,
            Frequency::annual()->value => static::annually()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return Frequency::class;
    }

    protected static function values(): array
    {
        return [
            'fortnightly' => 'FORTNIGHTLY',
            'monthly' => 'MONTHLY',
            'quarterly' => 'QUARTERLY',
            'semiAnnually' => 'SEMIANNUALLY',
            'annually' => 'ANNUALLY',
        ];
    }
}
