<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\Frequency as NodifiFrequency;
use Spatie\Enum\Enum;

/**
 * @method static self monthly()
 * @method static bool isMonthly(int|string $value = null)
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
            NodifiFrequency::monthly()->value => static::monthly()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiFrequency::class;
    }

    protected static function values(): array
    {
        return [
            'monthly' => 'Monthly',
        ];
    }
}
