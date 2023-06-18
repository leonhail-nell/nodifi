<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\Gender as NodifiGender;
use Spatie\Enum\Enum;

/**
 * @method static self male()
 * @method static self female()
 * @method static self other()
 * @method static bool isMale(int|string $value = null)
 * @method static bool isFemale(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 */
class Gender extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiGender::male()->value => static::male()->value,
            NodifiGender::female()->value => static::female()->value,
            NodifiGender::other()->value => static::male()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiGender::class;
    }
}
