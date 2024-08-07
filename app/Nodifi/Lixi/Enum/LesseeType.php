<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self accomodationHotels()
 * @method static self accomodationMotelsAndOtherLodgings()
 * @method static self carPark()
 * @method static self childCare()
 * @method static self corporate()
 * @method static self educationRelated()
 * @method static self experiencedPrivate()
 * @method static self government()
 * @method static self hospitalMedicalCentreDaySurgery()
 * @method static self institutional()
 * @method static self logistics()
 * @method static self majorRetail()
 * @method static self manufacturing()
 * @method static self minorRetail()
 * @method static self nursingHome()
 * @method static self otherResidential()
 * @method static self placeOfWorship()
 * @method static self pubsAndLicencedFacilities()
 * @method static self recreationalLeisureAndSporting()
 * @method static self retirementVillage()
 * @method static self specialAccomodation()
 * @method static self specialities()
 * @method static self startup()
 * @method static self studentAccomodation()
 * @method static self warehouse()
 * @method static bool isAccomodationHotels(int|string $value = null)
 * @method static bool isAccomodationMotelsAndOtherLodgings(int|string $value = null)
 * @method static bool isCarPark(int|string $value = null)
 * @method static bool isChildCare(int|string $value = null)
 * @method static bool isCorporate(int|string $value = null)
 * @method static bool isEducationRelated(int|string $value = null)
 * @method static bool isExperiencedPrivate(int|string $value = null)
 * @method static bool isGovernment(int|string $value = null)
 * @method static bool isHospitalMedicalCentreDaySurgery(int|string $value = null)
 * @method static bool isInstitutional(int|string $value = null)
 * @method static bool isLogistics(int|string $value = null)
 * @method static bool isMajorRetail(int|string $value = null)
 * @method static bool isManufacturing(int|string $value = null)
 * @method static bool isMinorRetail(int|string $value = null)
 * @method static bool isNursingHome(int|string $value = null)
 * @method static bool isOtherResidential(int|string $value = null)
 * @method static bool isPlaceOfWorship(int|string $value = null)
 * @method static bool isPubsAndLicencedFacilities(int|string $value = null)
 * @method static bool isRecreationalLeisureAndSporting(int|string $value = null)
 * @method static bool isRetirementVillage(int|string $value = null)
 * @method static bool isSpecialAccomodation(int|string $value = null)
 * @method static bool isSpecialities(int|string $value = null)
 * @method static bool isStartup(int|string $value = null)
 * @method static bool isStudentAccomodation(int|string $value = null)
 * @method static bool isWarehouse(int|string $value = null)
 */
class LesseeType extends Enum
{
    protected static function values(): array
    {
        return [
            'accomodationHotels' => 'Accomodation - Hotels',
            'accomodationMotelsAndOtherLodgings' => 'Accomodation - Motels and Other Lodgings',
            'carPark' => 'Car Park',
            'childCare' => 'Child Care',
            'corporate' => 'Corporate',
            'educationRelated' => 'Education Related',
            'experiencedPrivate' => 'Experienced Private',
            'government' => 'Government',
            'hospitalMedicalCentreDaySurgery' => 'Hospital, Medical Centre/Day Surgery',
            'institutional' => 'Institutional',
            'logistics' => 'Logistics',
            'majorRetail' => 'Major Retail',
            'manufacturing' => 'Manufacturing',
            'minorRetail' => 'Minor Retail',
            'nursingHome' => 'Nursing Home',
            'otherResidential' => 'Other Residential',
            'placeOfWorship' => 'Place of Worship',
            'pubsAndLicencedFacilities' => 'Pubs and Licenced Facilities',
            'recreationalLeisureAndSporting' => 'Recreational Leisure and Sporting',
            'retirementVillage' => 'Retirement Village',
            'specialAccomodation' => 'Special Accomodation',
            'specialities' => 'Specialities',
            'startup' => 'Startup',
            'studentAccomodation' => 'Student Accomodation',
            'warehouse' => 'Warehouse',
        ];
    }
}
