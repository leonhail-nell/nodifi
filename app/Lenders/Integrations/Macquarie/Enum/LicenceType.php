<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self full()
 * @method static self provisional()
 * @method static self learner()
 * @method static self heavyVehicle()
 * @method static self none()
 * @method static bool isFull(int|string $value = null)
 * @method static bool isProvisional(int|string $value = null)
 * @method static bool isLearner(int|string $value = null)
 * @method static bool isHeavyVehicle(int|string $value = null)
 * @method static bool isNone(int|string $value = null)
 */
class LicenceType extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            //
        ];
    }

    protected static function values(): array
    {
        return [
            'full' => 'FULL',
            'provisional' => 'PROVISIONAL',
            'learner' => 'LEARNER',
            'heavyVehicle' => 'HEAVY_VEHICLE',
            'none' => 'NONE',
        ];
    }

    public function nodifiEnum(): string
    {
        return '';
    }
}
