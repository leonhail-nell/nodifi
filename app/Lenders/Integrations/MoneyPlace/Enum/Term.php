<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\PreferredLoanTerm as NodifiPreferredLoanTerm;
use Spatie\Enum\Enum;

/**
 * @method static self three()
 * @method static self five()
 * @method static self seven()
 * @method static bool isThree(int|string $value = null)
 * @method static bool isFive(int|string $value = null)
 * @method static bool isSeven(int|string $value = null)
 */
class Term extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiPreferredLoanTerm::thirtySix()->value => static::three()->value,
            NodifiPreferredLoanTerm::sixty()->value => static::five()->value,
            NodifiPreferredLoanTerm::eightyFour()->value => static::seven()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiPreferredLoanTerm::class;
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'three' => 3,
            'five' => 5,
            'seven' => 7,
        ];
    }
}
