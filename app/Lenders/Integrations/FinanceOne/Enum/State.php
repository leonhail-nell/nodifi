<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\State as NodifiState;
use Spatie\Enum\Enum;

/**
 * @method static self act()
 * @method static self nsw()
 * @method static self vic()
 * @method static self qld()
 * @method static self sa()
 * @method static self wa()
 * @method static self tas()
 * @method static self nt()
 * @method static self outsideAustralia()
 * @method static bool isAct(int|string $value = null)
 * @method static bool isNsw(int|string $value = null)
 * @method static bool isVic(int|string $value = null)
 * @method static bool isQld(int|string $value = null)
 * @method static bool isSa(int|string $value = null)
 * @method static bool isWa(int|string $value = null)
 * @method static bool isTas(int|string $value = null)
 * @method static bool isNt(int|string $value = null)
 * @method static bool isOutsideAustralia(int|string $value = null)
 */
class State extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiState::australianCapitalTerritory()->value => static::act()->value,
            NodifiState::newSouthWales()->value => static::nsw()->value,
            NodifiState::victoria()->value => static::vic()->value,
            NodifiState::queensland()->value => static::qld()->value,
            NodifiState::southAustralia()->value => static::sa()->value,
            NodifiState::westernAustralia()->value => static::wa()->value,
            NodifiState::tasmania()->value => static::tas()->value,
            NodifiState::northernTerritory()->value => static::nt()->value,
            NodifiState::outsideAustralia()->value => static::outsideAustralia()->value,
        ];
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'outsideAustralia' => 'outside_australia',
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiState::class;
    }
}
