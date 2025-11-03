<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds;
use Spatie\Enum\Enum;

/**
 * @method static self outboardEngine()
 * @method static self trailer()
 * @method static self nil()
 * @method static bool isOutboardEngine(int|string $value = null)
 * @method static bool isTrailer(int|string $value = null)
 * @method static bool isNil(int|string $value = null)
 */
class SubType extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            Kinds\Purchase::lightTrailer()->value => self::trailer()->value,
            Kinds\Purchase::marineEngine()->value => self::outboardEngine()->value,
        ];
    }

    protected static function values(): array
    {
        return [
            'outboardEngine' => 'Outboard Engine',
            'trailer' => 'Trailer',
        ];
    }

    public function nodifiEnum(): string
    {
        return Kinds\Purchase::class;
    }
}
