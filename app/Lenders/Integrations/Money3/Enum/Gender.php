<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\Gender as NodifiGender;
use Spatie\Enum\Enum;

/**
 * @method static self female()
 * @method static self male()
 * @method static bool isFemale(int|string $value = null)
 * @method static bool isMale(int|string $value = null)
 */
class Gender extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiGender::female()->value => static::female()->value,
            NodifiGender::male()->value => static::male()->value,
            NodifiGender::other()->value => static::male()->value,
        ];
    }

    protected static function values(): array
    {
        return [
            'male' => 'Male',
            'female' => 'Female',
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiGender::class;
    }
}
