<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self agedCareUnit()
 * @method static self apartmentUnitFlat()
 * @method static self bedsitterBachelor()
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
 * @method static self propertyDevelopment()
 * @method static self relocatableHome()
 * @method static self resortUnit()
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
 *
 * @method static self isAgedCareUnit(int|string $value = null)
 * @method static self isApartmentUnitFlat(int|string $value = null)
 * @method static self isBedsitterBachelor(int|string $value = null)
 * @method static self isCompanyTitleUnit(int|string $value = null)
 * @method static self isConvertedCommercialProperty(int|string $value = null)
 * @method static self isConvertedIndustrialProperty(int|string $value = null)
 * @method static self isConvertedMotelUnits(int|string $value = null)
 * @method static self isDisplayHouse(int|string $value = null)
 * @method static self isDuplex(int|string $value = null)
 * @method static self isFullyDetachedHouse(int|string $value = null)
 * @method static self isHighDensityApartment(int|string $value = null)
 * @method static self isHolidayHome(int|string $value = null)
 * @method static self isHolidayRental(int|string $value = null)
 * @method static self isImprovedLand(int|string $value = null)
 * @method static self isKitHome(int|string $value = null)
 * @method static self isLowDensityApartment(int|string $value = null)
 * @method static self isLuxuryHouse(int|string $value = null)
 * @method static self isLuxuryOther(int|string $value = null)
 * @method static self isMediumDensityApartment(int|string $value = null)
 * @method static self isMultiDwelling(int|string $value = null)
 * @method static self isPropertyDevelopment(int|string $value = null)
 * @method static self isRelocatableHome(int|string $value = null)
 * @method static self isResortUnit(int|string $value = null)
 * @method static self isSemiDetachedHouse(int|string $value = null)
 * @method static self isServicedApartment(int|string $value = null)
 * @method static self isStrataHotelUnit(int|string $value = null)
 * @method static self isStrataTitleUnit(int|string $value = null)
 * @method static self isStudioWarehouseApartment(int|string $value = null)
 * @method static self isTerrace(int|string $value = null)
 * @method static self isTownhouse(int|string $value = null)
 * @method static self isUnitStudentAccommodation(int|string $value = null)
 * @method static self isVacantLand(int|string $value = null)
 * @method static self isVilla(int|string $value = null)
 */
class ResidentialType extends Enum
{
    protected static function values(): array
    {
        return [
            'agedCareUnit' => 'Aged Care Unit',
            'apartmentUnitFlat' => 'Apartment Unit Flat',
            'bedsitterBachelor' => 'Bedsitter Bachelor',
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
            'propertyDevelopment' => 'Property Development',
            'relocatableHome' => 'Relocatable Home',
            'resortUnit' => 'Resort Unit',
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
