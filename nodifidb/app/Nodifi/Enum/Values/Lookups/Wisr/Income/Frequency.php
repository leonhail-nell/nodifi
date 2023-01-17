<?php

namespace App\Nodifi\Enum\Values\Lookups\Wisr\Income;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\Frequency as NodifiFrequency;
use Spatie\Enum\Enum;

/**
 * @method static self annual()
 * @method static self fortnightly()
 * @method static self monthly()
 * @method static self weekly()
 *
 * @method static bool isAnnual(int|string $value = null)
 * @method static bool isFortnightly(int|string $value = null)
 * @method static bool isMonthly(int|string $value = null)
 * @method static bool isWeekly(int|string $value = null)
 */
class Frequency extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function lenderDefault(): ?Enum
    {
        return static::monthly();
    }

    public static function map(): array
    {
        return [
            NodifiFrequency::annual()->value => static::annual()->value,
            NodifiFrequency::fortnightly()->value => static::fortnightly()->value,
            NodifiFrequency::monthly()->value => static::monthly()->value,
            NodifiFrequency::weekly()->value => static::weekly()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiFrequency::class;
    }
}
