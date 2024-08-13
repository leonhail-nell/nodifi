<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\Frequency as NodifiFrequency;
use Spatie\Enum\Enum;

/**
 * @method static self weekly()
 * @method static self fortnightly()
 * @method static self monthly()
 * @method static bool isWeekly(int|string $value = null)
 * @method static bool isFortnightly(int|string $value = null)
 * @method static bool isMonthly(int|string $value = null)
 */
class DebtRepaymentFrequency extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiFrequency::weekly()->value => static::weekly()->value,
            NodifiFrequency::fortnightly()->value => static::fortnightly()->value,
            NodifiFrequency::monthly()->value => static::monthly()->value,
        ];
    }

    protected static function values(): array
    {
        return [
            'weekly' => 'Weekly',
            'fortnightly' => 'Fortnightly',
            'monthly' => 'Monthly',
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiFrequency::class;
    }
}
