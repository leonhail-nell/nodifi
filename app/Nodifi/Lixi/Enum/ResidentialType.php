<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self agedCareUnit()
 * @method static self apartmentUnitFlat()
 * @method static self bedsitterBachelor()
 * @method static self blockOfUnitsOrFlats()
 * @method static self companyTitleUnit()
 * @method static self convertedCommercialProperty()
 * @method static self convertedIndustrialProperty()
 * @method static self convertedMotelUnits()
 * @method static self displayHouse()
 * @method static self duplex()
 * @method static self fullyDetachedHouse()
 * @method static self highDensityApartment()
 * @method static self holidayHome()
 * @method static self holidayRental()
 * @method static self improvedLand()
 * @method static self kitHome()
 * @method static self lowDensityApartment()
 * @method static self luxuryHouse()
 * @method static self luxuryOther()
 * @method static self mediumDensityApartment()
 * @method static self multiDwelling()
 * @method static self other()
 * @method static self propertyDevelopment()
 * @method static self relocatableHome()
 * @method static self resortUnit()
 * @method static self ruralResidential()
 * @method static self semiDetachedHouse()
 * @method static self servicedApartment()
 * @method static self strataHotelUnit()
 * @method static self strataTitleUnit()
 * @method static self studioWarehouseApartment()
 * @method static self terrace()
 * @method static self townhouse()
 * @method static self unitStudentAccommodation()
 * @method static self vacantLand()
 * @method static self villa()
 * @method static bool isAgedCareUnit(int|string $value = null)
 * @method static bool isApartmentUnitFlat(int|string $value = null)
 * @method static bool isBedsitterBachelor(int|string $value = null)
 * @method static bool isBlockOfUnitsOrFlats(int|string $value = null)
 * @method static bool isCompanyTitleUnit(int|string $value = null)
 * @method static bool isConvertedCommercialProperty(int|string $value = null)
 * @method static bool isConvertedIndustrialProperty(int|string $value = null)
 * @method static bool isConvertedMotelUnits(int|string $value = null)
 * @method static bool isDisplayHouse(int|string $value = null)
 * @method static bool isDuplex(int|string $value = null)
 * @method static bool isFullyDetachedHouse(int|string $value = null)
 * @method static bool isHighDensityApartment(int|string $value = null)
 * @method static bool isHolidayHome(int|string $value = null)
 * @method static bool isHolidayRental(int|string $value = null)
 * @method static bool isImprovedLand(int|string $value = null)
 * @method static bool isKitHome(int|string $value = null)
 * @method static bool isLowDensityApartment(int|string $value = null)
 * @method static bool isLuxuryHouse(int|string $value = null)
 * @method static bool isLuxuryOther(int|string $value = null)
 * @method static bool isMediumDensityApartment(int|string $value = null)
 * @method static bool isMultiDwelling(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isPropertyDevelopment(int|string $value = null)
 * @method static bool isRelocatableHome(int|string $value = null)
 * @method static bool isResortUnit(int|string $value = null)
 * @method static bool isRuralResidential(int|string $value = null)
 * @method static bool isSemiDetachedHouse(int|string $value = null)
 * @method static bool isServicedApartment(int|string $value = null)
 * @method static bool isStrataHotelUnit(int|string $value = null)
 * @method static bool isStrataTitleUnit(int|string $value = null)
 * @method static bool isStudioWarehouseApartment(int|string $value = null)
 * @method static bool isTerrace(int|string $value = null)
 * @method static bool isTownhouse(int|string $value = null)
 * @method static bool isUnitStudentAccommodation(int|string $value = null)
 * @method static bool isVacantLand(int|string $value = null)
 * @method static bool isVilla(int|string $value = null)
 */
class ResidentialType extends Enum
{
    protected static function values(): array
    {
        return [
            'agedCareUnit' => 'Aged Care Unit',
            'apartmentUnitFlat' => 'Apartment Unit Flat',
            'bedsitterBachelor' => 'Bedsitter Bachelor',
            'blockOfUnitsOrFlats' => 'Block of Units or Flats',
            'companyTitleUnit' => 'Company Title Unit',
            'convertedCommercialProperty' => 'Converted Commercial Property',
            'convertedIndustrialProperty' => 'Converted Industrial Property',
            'convertedMotelUnits' => 'Converted Motel Units',
            'displayHouse' => 'Display House',
            'duplex' => 'Duplex',
            'fullyDetachedHouse' => 'Fully Detached House',
            'highDensityApartment' => 'High Density Apartment',
            'holidayHome' => 'Holiday Home',
            'holidayRental' => 'Holiday Rental',
            'improvedLand' => 'Improved Land',
            'kitHome' => 'Kit Home',
            'lowDensityApartment' => 'Low Density Apartment',
            'luxuryHouse' => 'Luxury House',
            'luxuryOther' => 'Luxury Other',
            'mediumDensityApartment' => 'Medium Density Apartment',
            'multiDwelling' => 'Multi Dwelling',
            'other' => 'Other',
            'propertyDevelopment' => 'Property Development',
            'relocatableHome' => 'Relocatable Home',
            'resortUnit' => 'Resort Unit',
            'ruralResidential' => 'Rural Residential',
            'semiDetachedHouse' => 'Semi Detached House',
            'servicedApartment' => 'Serviced Apartment',
            'strataHotelUnit' => 'Strata Hotel Unit',
            'strataTitleUnit' => 'Strata Title Unit',
            'studioWarehouseApartment' => 'Studio Warehouse Apartment',
            'terrace' => 'Terrace',
            'townhouse' => 'Townhouse',
            'unitStudentAccommodation' => 'Unit Student Accommodation',
            'vacantLand' => 'Vacant Land',
            'villa' => 'Villa',
        ];
    }
}
