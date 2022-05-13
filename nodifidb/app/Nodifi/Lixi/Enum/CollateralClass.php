<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self account()
 * @method static self agriculture()
 * @method static self aircraft()
 * @method static self aircraftEngine()
 * @method static self airframe()
 * @method static self allPresentandAfterAcquiredPropertyWithException()
 * @method static self allPresentandAfterAcquiredPropertyWithoutException()
 * @method static self chattelPaper()
 * @method static self circuitLayout()
 * @method static self copyright()
 * @method static self crops()
 * @method static self currency()
 * @method static self design()
 * @method static self documentofTitle()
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
 * @method static self isAccount(int|string $value = null)
 * @method static self isAgriculture(int|string $value = null)
 * @method static self isAircraft(int|string $value = null)
 * @method static self isAircraftEngine(int|string $value = null)
 * @method static self isAirframe(int|string $value = null)
 * @method static self isAllPresentandAfterAcquiredPropertyWithException(int|string $value = null)
 * @method static self isAllPresentandAfterAcquiredPropertyWithoutException(int|string $value = null)
 * @method static self isChattelPaper(int|string $value = null)
 * @method static self isCircuitLayout(int|string $value = null)
 * @method static self isCopyright(int|string $value = null)
 * @method static self isCrops(int|string $value = null)
 * @method static self isCurrency(int|string $value = null)
 * @method static self isDesign(int|string $value = null)
 * @method static self isDocumentofTitle(int|string $value = null)
 * @method static self isGeneralIntangible(int|string $value = null)
 * @method static self isHelicopter(int|string $value = null)
 * @method static self isIntellectualProperty(int|string $value = null)
 * @method static self isIntermediateSecurity(int|string $value = null)
 * @method static self isInvestmentInstrument(int|string $value = null)
 * @method static self isLivestock(int|string $value = null)
 * @method static self isMotorVehicle(int|string $value = null)
 * @method static self isNegotiableInstrument(int|string $value = null)
 * @method static self isOtherGoods(int|string $value = null)
 * @method static self isPatent(int|string $value = null)
 * @method static self isPlantBreedersRight(int|string $value = null)
 * @method static self isSmallAircraft(int|string $value = null)
 * @method static self isTradeMark(int|string $value = null)
 * @method static self isUnknown(int|string $value = null)
 * @method static self isUnsupported(int|string $value = null)
 * @method static self isWatercraft(int|string $value = null)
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
            'allPresentandAfterAcquiredPropertyWithException' => 'All Present and After Acquired Property With Exception',
            'allPresentandAfterAcquiredPropertyWithoutException' => 'All Present and After Acquired Property Without Exception',
            'chattelPaper' => 'Chattel Paper',
            'circuitLayout' => 'Circuit Layout',
            'copyright' => 'Copyright',
            'crops' => 'Crops',
            'currency' => 'Currency',
            'design' => 'Design',
            'documentofTitle' => 'Document of Title',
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
