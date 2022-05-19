<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self audioVisual()
 * @method static self clientComputing()
 * @method static self gaming()
 * @method static self hiFi()
 * @method static self networkInfrastructure()
 * @method static self other()
 * @method static self peripherals()
 * @method static self photography()
 * @method static self pointOfSaleSystem()
 * @method static self portableAudio()
 * @method static self securityHardwareAndAppliances()
 * @method static self serverComputing()
 * @method static self software()
 * @method static self storageInfrastructure()
 * @method static self surveillanceEquipment()
 * @method static self television()
 * @method static self video()
 *
 * @method static bool isAudioVisual(int|string $value = null)
 * @method static bool isClientComputing(int|string $value = null)
 * @method static bool isGaming(int|string $value = null)
 * @method static bool isHiFi(int|string $value = null)
 * @method static bool isNetworkInfrastructure(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isPeripherals(int|string $value = null)
 * @method static bool isPhotography(int|string $value = null)
 * @method static bool isPointOfSaleSystem(int|string $value = null)
 * @method static bool isPortableAudio(int|string $value = null)
 * @method static bool isSecurityHardwareAndAppliances(int|string $value = null)
 * @method static bool isServerComputing(int|string $value = null)
 * @method static bool isSoftware(int|string $value = null)
 * @method static bool isStorageInfrastructure(int|string $value = null)
 * @method static bool isSurveillanceEquipment(int|string $value = null)
 * @method static bool isTelevision(int|string $value = null)
 * @method static bool isVideo(int|string $value = null)
 */
class ITAndAVEquipmentType extends Enum
{
    protected static function values(): array
    {
        return [
            'audioVisual' => 'Audio Visual',
            'clientComputing' => 'Client Computing',
            'gaming' => 'Gaming',
            'hiFi' => 'HiFi',
            'networkInfrastructure' => 'Network Infrastructure',
            'other' => 'Other',
            'peripherals' => 'Peripherals',
            'photography' => 'Photography',
            'pointOfSaleSystem' => 'Point of Sale System',
            'portableAudio' => 'Portable Audio',
            'securityHardwareAndAppliances' => 'Security Hardware and Appliances',
            'serverComputing' => 'Server Computing',
            'software' => 'Software',
            'storageInfrastructure' => 'Storage Infrastructure',
            'surveillanceEquipment' => 'Surveillance Equipment',
            'television' => 'Television',
            'video' => 'Video',
        ];
    }
}
