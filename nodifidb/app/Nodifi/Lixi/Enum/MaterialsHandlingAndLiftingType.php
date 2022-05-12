<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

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
 * @method static self isCrane(int|string $value = null)
 * @method static self isForklift(int|string $value = null)
 * @method static self isJackLifting(int|string $value = null)
 * @method static self isLiftElevator(int|string $value = null)
 * @method static self isOther(int|string $value = null)
 * @method static self isScissorLift(int|string $value = null)
 * @method static self isStorage(int|string $value = null)
 * @method static self isTelescopicHandler(int|string $value = null)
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
