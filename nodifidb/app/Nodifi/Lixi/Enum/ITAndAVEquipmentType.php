<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self audioVisual()
 * @method static self clientComputing()
 * @method static self gaming()
 * @method static self hiFi()
 * @method static self networkInfrastructure()
 * @method static self other()
 * @method static self peripherals()
 * @method static self photography()
 * @method static self pointofSaleSystem()
 * @method static self portableAudio()
 * @method static self securityHardwareandAppliances()
 * @method static self serverComputing()
 * @method static self software()
 * @method static self storageInfrastructure()
 * @method static self surveillanceEquipment()
 * @method static self television()
 * @method static self video()
 *
 * @method static self isAudioVisual(int|string $value = null)
 * @method static self isClientComputing(int|string $value = null)
 * @method static self isGaming(int|string $value = null)
 * @method static self isHiFi(int|string $value = null)
 * @method static self isNetworkInfrastructure(int|string $value = null)
 * @method static self isOther(int|string $value = null)
 * @method static self isPeripherals(int|string $value = null)
 * @method static self isPhotography(int|string $value = null)
 * @method static self isPointofSaleSystem(int|string $value = null)
 * @method static self isPortableAudio(int|string $value = null)
 * @method static self isSecurityHardwareandAppliances(int|string $value = null)
 * @method static self isServerComputing(int|string $value = null)
 * @method static self isSoftware(int|string $value = null)
 * @method static self isStorageInfrastructure(int|string $value = null)
 * @method static self isSurveillanceEquipment(int|string $value = null)
 * @method static self isTelevision(int|string $value = null)
 * @method static self isVideo(int|string $value = null)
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
            'pointofSaleSystem' => 'Point of Sale System',
            'portableAudio' => 'Portable Audio',
            'securityHardwareandAppliances' => 'Security Hardware and Appliances',
            'serverComputing' => 'Server Computing',
            'software' => 'Software',
            'storageInfrastructure' => 'Storage Infrastructure',
            'surveillanceEquipment' => 'Surveillance Equipment',
            'television' => 'Television',
            'video' => 'Video',
        ];
    }
}
