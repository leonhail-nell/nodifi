<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\OccupancySituation;
use Spatie\Enum\Enum;

/**
 * @method static self residential()
 * @method static self mailing()
 * @method static self other()
 * @method static self previous()
 * @method static self previous2()
 * @method static self previous3()
 * @method static self previous4()
 * @method static self previous5()
 * @method static bool isResidential(int|string $value = null)
 * @method static bool isMailing(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isPrevious(int|string $value = null)
 * @method static bool isPrevious2(int|string $value = null)
 * @method static bool isPrevious3(int|string $value = null)
 * @method static bool isPrevious4(int|string $value = null)
 * @method static bool isPrevious5(int|string $value = null)
 */
class AddressType extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            OccupancySituation::current()->value => static::residential()->value,
            OccupancySituation::previous()->value => static::previous()->value,
        ];
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'residential' => 'Residential',
            'mailing' => 'Mailing',
            'other' => 'Other',
            'previous' => 'Previous',
            'previous2' => 'Previous 2',
            'previous3' => 'Previous 3',
            'previous4' => 'Previous 4',
            'previous5' => 'Previous 5',
        ];
    }

    public function nodifiEnum(): string
    {
        return OccupancySituation::class;
    }
}
