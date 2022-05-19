<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self crane()
 * @method static self forklift()
 * @method static self jackLifting()
 * @method static self liftElevator()
 * @method static self other()
 * @method static self scissorLift()
 * @method static self storage()
 * @method static self telescopicHandler()
 *
 * @method static bool isCrane(int|string $value = null)
 * @method static bool isForklift(int|string $value = null)
 * @method static bool isJackLifting(int|string $value = null)
 * @method static bool isLiftElevator(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isScissorLift(int|string $value = null)
 * @method static bool isStorage(int|string $value = null)
 * @method static bool isTelescopicHandler(int|string $value = null)
 */
class MaterialsHandlingAndLiftingType extends Enum
{
    protected static function values(): array
    {
        return [
            'crane' => 'Crane',
            'forklift' => 'Forklift',
            'jackLifting' => 'Jack / Lifting',
            'liftElevator' => 'Lift / Elevator',
            'other' => 'Other',
            'scissorLift' => 'Scissor Lift',
            'storage' => 'Storage',
            'telescopicHandler' => 'Telescopic Handler',
        ];
    }
}
