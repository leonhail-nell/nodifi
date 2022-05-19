<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self account()
 * @method static self agriculture()
 * @method static self aircraft()
 * @method static self aircraftEngine()
 * @method static self airframe()
 * @method static self allPresentAndAfterAcquiredPropertyWithException()
 * @method static self allPresentAndAfterAcquiredPropertyWithoutException()
 * @method static self chattelPaper()
 * @method static self circuitLayout()
 * @method static self copyright()
 * @method static self crops()
 * @method static self currency()
 * @method static self design()
 * @method static self documentOfTitle()
 * @method static self generalIntangible()
 * @method static self helicopter()
 * @method static self intellectualProperty()
 * @method static self intermediateSecurity()
 * @method static self investmentInstrument()
 * @method static self livestock()
 * @method static self motorVehicle()
 * @method static self negotiableInstrument()
 * @method static self otherGoods()
 * @method static self patent()
 * @method static self plantBreedersRight()
 * @method static self smallAircraft()
 * @method static self tradeMark()
 * @method static self unknown()
 * @method static self unsupported()
 * @method static self watercraft()
 *
 * @method static bool isAccount(int|string $value = null)
 * @method static bool isAgriculture(int|string $value = null)
 * @method static bool isAircraft(int|string $value = null)
 * @method static bool isAircraftEngine(int|string $value = null)
 * @method static bool isAirframe(int|string $value = null)
 * @method static bool isAllPresentAndAfterAcquiredPropertyWithException(int|string $value = null)
 * @method static bool isAllPresentAndAfterAcquiredPropertyWithoutException(int|string $value = null)
 * @method static bool isChattelPaper(int|string $value = null)
 * @method static bool isCircuitLayout(int|string $value = null)
 * @method static bool isCopyright(int|string $value = null)
 * @method static bool isCrops(int|string $value = null)
 * @method static bool isCurrency(int|string $value = null)
 * @method static bool isDesign(int|string $value = null)
 * @method static bool isDocumentOfTitle(int|string $value = null)
 * @method static bool isGeneralIntangible(int|string $value = null)
 * @method static bool isHelicopter(int|string $value = null)
 * @method static bool isIntellectualProperty(int|string $value = null)
 * @method static bool isIntermediateSecurity(int|string $value = null)
 * @method static bool isInvestmentInstrument(int|string $value = null)
 * @method static bool isLivestock(int|string $value = null)
 * @method static bool isMotorVehicle(int|string $value = null)
 * @method static bool isNegotiableInstrument(int|string $value = null)
 * @method static bool isOtherGoods(int|string $value = null)
 * @method static bool isPatent(int|string $value = null)
 * @method static bool isPlantBreedersRight(int|string $value = null)
 * @method static bool isSmallAircraft(int|string $value = null)
 * @method static bool isTradeMark(int|string $value = null)
 * @method static bool isUnknown(int|string $value = null)
 * @method static bool isUnsupported(int|string $value = null)
 * @method static bool isWatercraft(int|string $value = null)
 */
class CollateralClass extends Enum
{
    protected static function values(): array
    {
        return [
            'account' => 'Account',
            'agriculture' => 'Agriculture',
            'aircraft' => 'Aircraft',
            'aircraftEngine' => 'Aircraft Engine',
            'airframe' => 'Airframe',
            'allPresentAndAfterAcquiredPropertyWithException' => 'All Present and After Acquired Property With Exception',
            'allPresentAndAfterAcquiredPropertyWithoutException' => 'All Present and After Acquired Property Without Exception',
            'chattelPaper' => 'Chattel Paper',
            'circuitLayout' => 'Circuit Layout',
            'copyright' => 'Copyright',
            'crops' => 'Crops',
            'currency' => 'Currency',
            'design' => 'Design',
            'documentOfTitle' => 'Document of Title',
            'generalIntangible' => 'General Intangible',
            'helicopter' => 'Helicopter',
            'intellectualProperty' => 'Intellectual Property',
            'intermediateSecurity' => 'Intermediate Security',
            'investmentInstrument' => 'Investment Instrument',
            'livestock' => 'Livestock',
            'motorVehicle' => 'Motor Vehicle',
            'negotiableInstrument' => 'Negotiable Instrument',
            'otherGoods' => 'Other Goods',
            'patent' => 'Patent',
            'plantBreedersRight' => 'Plant Breeders Right',
            'smallAircraft' => 'Small Aircraft',
            'tradeMark' => 'Trade Mark',
            'unknown' => 'Unknown',
            'unsupported' => 'Unsupported',
            'watercraft' => 'Watercraft',
        ];
    }
}
