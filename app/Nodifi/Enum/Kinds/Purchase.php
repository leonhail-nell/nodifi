<?php

namespace App\Nodifi\Enum\Kinds;

/**
 * @method static self motorVehicle()
 * @method static self marineEngine()
 * @method static self motorbikeRoadRegistered()
 * @method static self motorhome()
 * @method static self trailBikeUnregistered()
 * @method static self boatMoared()
 * @method static self boatTrailered()
 * @method static self camperTrailer()
 * @method static self caravan()
 * @method static self jetski()
 * @method static self horseFloat()
 * @method static self lightTrailer()
 * @method static bool isMotorVehicle(int|string $value = null)
 * @method static bool isMarineEngine(int|string $value = null)
 * @method static bool isMotorbikeRoadRegistered(int|string $value = null)
 * @method static bool isMotorhome(int|string $value = null)
 * @method static bool isTrailBikeUnregistered(int|string $value = null)
 * @method static bool isBoatMoared(int|string $value = null)
 * @method static bool isBoatTrailered(int|string $value = null)
 * @method static bool isCamperTrailer(int|string $value = null)
 * @method static bool isCaravan(int|string $value = null)
 * @method static bool isJetski(int|string $value = null)
 * @method static bool isHorseFloat(int|string $value = null)
 * @method static bool isLightTrailer(int|string $value = null)
 */
class Purchase extends Kind
{
    protected static function values(): array
    {
        return [
            'agriculturalMachinery' => '9-22',
            'yellowGoods' => '9-24',
        ];
    }
}
