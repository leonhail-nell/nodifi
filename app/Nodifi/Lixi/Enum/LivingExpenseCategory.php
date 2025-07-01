<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Enums\LivingExpenseType;
use App\Nodifi\Lixi\Enum;

/**
 * These values map directly to the Lixi spec via the @Category attribute.
 *
 * @method static self bodyCorporateFeesStrataFeesAndLandTaxOnOwnerOccupiedPrincipalPlaceOfResidence()
 * @method static self childcare()
 * @method static self clothingAndPersonalCare()
 * @method static self education()
 * @method static self generalBasicInsurances()
 * @method static self groceries()
 * @method static self healthInsurance()
 * @method static self higherEducationVocationalTrainingAndProfessionalFees()
 * @method static self insurance()
 * @method static self investmentPropertyRunningCosts()
 * @method static self investmentPropertyUtilitiesRatesAndRelatedCosts()
 * @method static self landTaxOnOwnerOccupiedPrincipalPlaceOfResidence()
 * @method static self medicalAndHealth()
 * @method static self other()
 * @method static self ownerOccupiedPropertyUtilitiesRatesAndRelatedCosts()
 * @method static self petCare()
 * @method static self primaryResidenceOngoingRunningCosts()
 * @method static self primaryResidenceRunningCosts()
 * @method static self privateSchoolingAndTuition()
 * @method static self publicOrGovernmentPrimaryAndSecondaryEducation()
 * @method static self recreationAndEntertainment()
 * @method static self secondaryResidenceRunningCosts()
 * @method static self sicknessAndPersonalAccidentInsuranceLifeInsurance()
 * @method static self telephoneInternetPayTVAndMediaStreamingSubscriptions()
 * @method static self transport()
 * @method static bool isBodyCorporateFeesStrataFeesAndLandTaxOnOwnerOccupiedPrincipalPlaceOfResidence(int|string $value = null)
 * @method static bool isChildcare(int|string $value = null)
 * @method static bool isClothingAndPersonalCare(int|string $value = null)
 * @method static bool isEducation(int|string $value = null)
 * @method static bool isGeneralBasicInsurances(int|string $value = null)
 * @method static bool isGroceries(int|string $value = null)
 * @method static bool isHealthInsurance(int|string $value = null)
 * @method static bool isHigherEducationVocationalTrainingAndProfessionalFees(int|string $value = null)
 * @method static bool isInsurance(int|string $value = null)
 * @method static bool isInvestmentPropertyRunningCosts(int|string $value = null)
 * @method static bool isInvestmentPropertyUtilitiesRatesAndRelatedCosts(int|string $value = null)
 * @method static bool isLandTaxOnOwnerOccupiedPrincipalPlaceOfResidence(int|string $value = null)
 * @method static bool isMedicalAndHealth(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isOwnerOccupiedPropertyUtilitiesRatesAndRelatedCosts(int|string $value = null)
 * @method static bool isPetCare(int|string $value = null)
 * @method static bool isPrimaryResidenceOngoingRunningCosts(int|string $value = null)
 * @method static bool isPrimaryResidenceRunningCosts(int|string $value = null)
 * @method static bool isPrivateSchoolingAndTuition(int|string $value = null)
 * @method static bool isPublicOrGovernmentPrimaryAndSecondaryEducation(int|string $value = null)
 * @method static bool isRecreationAndEntertainment(int|string $value = null)
 * @method static bool isSecondaryResidenceRunningCosts(int|string $value = null)
 * @method static bool isSicknessAndPersonalAccidentInsuranceLifeInsurance(int|string $value = null)
 * @method static bool isTelephoneInternetPayTVAndMediaStreamingSubscriptions(int|string $value = null)
 * @method static bool isTransport(int|string $value = null)
 *
 * These are custom values mapped to the MyCRM-Lixi integration via the @Description attribute
 * @method static self childCare()
 * @method static self higherEducationVocationalTrainingexcludingHECSHELP()
 * @method static self privateSchoolCosts()
 * @method static self publicSchoolCosts()
 * @method static self clothingFootwear()
 * @method static self cosmetics()
 * @method static self dryCleaning()
 * @method static self furnishingsElectrical()
 * @method static self homeOperation()
 * @method static self buildingInsurance()
 * @method static self contentsInsurance()
 * @method static self incomeProtection()
 * @method static self lifeInsurance()
 * @method static self alcoholTobacco()
 * @method static self cinemaConcertsMemberships()
 * @method static self diningOut()
 * @method static self gambling()
 * @method static self gymSports()
 * @method static self medicalHealth()
 * @method static self naturalTherapies()
 * @method static self personalCare()
 * @method static self pets()
 * @method static self travelHolidays()
 * @method static self voluntarySuper()
 * @method static self giftsMiscellaneous()
 * @method static self homeRepairs()
 * @method static self regularDonations()
 * @method static self repairsMaintenance()
 * @method static self runningCosts()
 * @method static self petrol()
 * @method static self publicTransport()
 * @method static self registration()
 * @method static self taxiRideSharing()
 * @method static self tollsParkingetc()
 * @method static self vehicleInsurance()
 * @method static self vehicleMaintenance()
 * @method static self homeMobilePhone()
 * @method static self internetPayTVMediaStreamingSubscriptions()
 * @method static self bodyCorporate()
 * @method static self councilRates()
 * @method static self electricityGas()
 * @method static self waterSewer()
 * @method static bool isChildCare(int|string $value = null)
 * @method static bool isHigherEducationVocationalTrainingexcludingHECSHELP(int|string $value = null)
 * @method static bool isPrivateSchoolCosts(int|string $value = null)
 * @method static bool isPublicSchoolCosts(int|string $value = null)
 * @method static bool isClothingFootwear(int|string $value = null)
 * @method static bool isCosmetics(int|string $value = null)
 * @method static bool isDryCleaning(int|string $value = null)
 * @method static bool isFurnishingsElectrical(int|string $value = null)
 * @method static bool isHomeOperation(int|string $value = null)
 * @method static bool isBuildingInsurance(int|string $value = null)
 * @method static bool isContentsInsurance(int|string $value = null)
 * @method static bool isIncomeProtection(int|string $value = null)
 * @method static bool isLifeInsurance(int|string $value = null)
 * @method static bool isAlcoholTobacco(int|string $value = null)
 * @method static bool isCinemaConcertsMemberships(int|string $value = null)
 * @method static bool isDiningOut(int|string $value = null)
 * @method static bool isGambling(int|string $value = null)
 * @method static bool isGymSports(int|string $value = null)
 * @method static bool isMedicalHealth(int|string $value = null)
 * @method static bool isNaturalTherapies(int|string $value = null)
 * @method static bool isPersonalCare(int|string $value = null)
 * @method static bool isPets(int|string $value = null)
 * @method static bool isTravelHolidays(int|string $value = null)
 * @method static bool isVoluntarySuper(int|string $value = null)
 * @method static bool isGiftsMiscellaneous(int|string $value = null)
 * @method static bool isHomeRepairs(int|string $value = null)
 * @method static bool isRegularDonations(int|string $value = null)
 * @method static bool isRepairsMaintenance(int|string $value = null)
 * @method static bool isRunningCosts(int|string $value = null)
 * @method static bool isPetrol(int|string $value = null)
 * @method static bool isPublicTransport(int|string $value = null)
 * @method static bool isRegistration(int|string $value = null)
 * @method static bool isTaxiRideSharing(int|string $value = null)
 * @method static bool isTollsParkingetc(int|string $value = null)
 * @method static bool isVehicleInsurance(int|string $value = null)
 * @method static bool isVehicleMaintenance(int|string $value = null)
 * @method static bool isHomeMobilePhone(int|string $value = null)
 * @method static bool isInternetPayTVMediaStreamingSubscriptions(int|string $value = null)
 * @method static bool isBodyCorporate(int|string $value = null)
 * @method static bool isCouncilRates(int|string $value = null)
 * @method static bool isElectricityGas(int|string $value = null)
 * @method static bool isWaterSewer(int|string $value = null)
 */
class LivingExpenseCategory extends Enum
{
    protected static function values(): array
    {
        return [
            'bodyCorporateFeesStrataFeesAndLandTaxOnOwnerOccupiedPrincipalPlaceOfResidence' => 'Body Corporate Fees, Strata Fees and Land Tax on Owner Occupied Principal Place of Residence',
            'childcare' => 'Childcare',
            'clothingAndPersonalCare' => 'Clothing and personal care',
            'education' => 'Education',
            'generalBasicInsurances' => 'General Basic Insurances',
            'groceries' => 'Groceries',
            'healthInsurance' => 'Health Insurance',
            'higherEducationVocationalTrainingAndProfessionalFees' => 'Higher Education, Vocational Training and Professional Fees',
            'insurance' => 'Insurance',
            'investmentPropertyRunningCosts' => 'Investment Property Running Costs',
            'investmentPropertyUtilitiesRatesAndRelatedCosts' => 'Investment property utilities, rates and related costs',
            'landTaxOnOwnerOccupiedPrincipalPlaceOfResidence' => 'Land Tax on Owner Occupied Principal Place of Residence',
            'medicalAndHealth' => 'Medical and health',
            'other' => 'Other',
            'ownerOccupiedPropertyUtilitiesRatesAndRelatedCosts' => 'Owner occupied property utilities, rates and related costs',
            'petCare' => 'Pet Care',
            'primaryResidenceOngoingRunningCosts' => 'Primary Residence Ongoing Running Costs',
            'primaryResidenceRunningCosts' => 'Primary Residence Running Costs',
            'privateSchoolingAndTuition' => 'Private Schooling and Tuition',
            'publicOrGovernmentPrimaryAndSecondaryEducation' => 'Public or Government Primary and Secondary Education',
            'recreationAndEntertainment' => 'Recreation and entertainment',
            'secondaryResidenceRunningCosts' => 'Secondary Residence Running Costs',
            'sicknessAndPersonalAccidentInsuranceLifeInsurance' => 'Sickness and Personal Accident Insurance, Life Insurance',
            'telephoneInternetPayTVAndMediaStreamingSubscriptions' => 'Telephone, internet, pay TV and media streaming subscriptions',
            'transport' => 'Transport',

            // These values are derivced from LivingExpenseCategory.@Description property to cater to MyCRM-Lixi
            'alcoholTobacco' => 'Alcohol / Tobacco',
            'bodyCorporate' => 'Body Corporate',
            'buildingInsurance' => 'Building Insurance',
            'childCare' => 'Child Care',
            'cinemaConcertsMemberships' => 'Cinema/Concerts/Memberships',
            'clothingFootwear' => 'Clothing & Footwear',
            'contentsInsurance' => 'Contents Insurance',
            'cosmetics' => 'Cosmetics',
            'councilRates' => 'Council Rates',
            'diningOut' => 'Dining Out',
            'dryCleaning' => 'Dry Cleaning',
            'electricityGas' => 'Electricity & Gas',
            'furnishingsElectrical' => 'Furnishings & Electrical',
            'gambling' => 'Gambling',
            'giftsMiscellaneous' => 'Gifts & Miscellaneous',
            'gymSports' => 'Gym / Sports',
            'higherEducationVocationalTrainingexcludingHECSHELP' => 'Higher Education & Vocational Training (excluding HECS/HELP)',
            'homeMobilePhone' => 'Home/Mobile Phone',
            'homeOperation' => 'Home Operation',
            'homeRepairs' => 'Home Repairs',
            'incomeProtection' => 'Income Protection',
            'internetPayTVMediaStreamingSubscriptions' => 'Internet, Pay TV & Media Streaming Subscriptions',
            'lifeInsurance' => 'Life Insurance',
            'medicalHealth' => 'Medical & Health',
            'naturalTherapies' => 'Natural Therapies',
            'personalCare' => 'Personal Care',
            'petrol' => 'Petrol',
            'pets' => 'Pets',
            'privateSchoolCosts' => 'Private School Costs',
            'publicSchoolCosts' => 'Public School Costs',
            'publicTransport' => 'Public Transport',
            'registration' => 'Registration',
            'regularDonations' => 'Regular Donations',
            'repairsMaintenance' => 'Repairs & Maintenance',
            'runningCosts' => 'Running Costs',
            'taxiRideSharing' => 'Taxi/Ride Sharing',
            'tollsParkingetc' => 'Tolls/Parking etc',
            'travelHolidays' => 'Travel & Holidays',
            'vehicleInsurance' => 'Vehicle Insurance',
            'vehicleMaintenance' => 'Vehicle Maintenance',
            'voluntarySuper' => 'Voluntary Super',
            'waterSewer' => 'Water & Sewer',
        ];
    }

    public function toNodifi(): ?string
    {
        return [
            // These values are derived from the LivingExpenseCategory.@Category property
            'bodyCorporateFeesStrataFeesAndLandTaxOnOwnerOccupiedPrincipalPlaceOfResidence' => LivingExpenseType::BodyCorporateStrataLandTax->value,
            'childcare' => LivingExpenseType::OtherGeneralLiving->value,
            'clothingAndPersonalCare' => LivingExpenseType::ClothingAndPersonalCare->value,
            'education' => LivingExpenseType::PublicSchooling->value,
            'generalBasicInsurances' => LivingExpenseType::OtherInsurance->value,
            'groceries' => LivingExpenseType::GroceriesFoodAndAlcohol->value,
            'healthInsurance' => LivingExpenseType::HealthInsurance->value,
            'higherEducationVocationalTrainingAndProfessionalFees' => LivingExpenseType::HigherEducationAndCourses->value,
            'insurance' => LivingExpenseType::OtherInsurance->value,
            'investmentPropertyRunningCosts' => LivingExpenseType::InvestmentPropertyMaintenance->value,
            'investmentPropertyUtilitiesRatesAndRelatedCosts' => LivingExpenseType::InvestmentPropertyCouncilRates->value,
            'landTaxOnOwnerOccupiedPrincipalPlaceOfResidence' => LivingExpenseType::BodyCorporateStrataLandTax->value,
            'medicalAndHealth' => LivingExpenseType::MedicalAndHealth->value,
            'other' => LivingExpenseType::OtherGeneralLiving->value,
            'ownerOccupiedPropertyUtilitiesRatesAndRelatedCosts' => LivingExpenseType::OwnerOccupiedCouncilRates->value,
            'petCare' => LivingExpenseType::PetCare->value,
            'primaryResidenceOngoingRunningCosts' => LivingExpenseType::OwnerOccupiedPropertyMaintenance->value,
            'primaryResidenceRunningCosts' => LivingExpenseType::OwnerOccupiedPropertyMaintenance->value,
            'privateSchoolingAndTuition' => LivingExpenseType::PrivateSchooling->value,
            'publicOrGovernmentPrimaryAndSecondaryEducation' => LivingExpenseType::PublicSchooling->value,
            'recreationAndEntertainment' => LivingExpenseType::RecreationAndEntertainment->value,
            'secondaryResidenceRunningCosts' => LivingExpenseType::InvestmentPropertyMaintenance->value,
            'sicknessAndPersonalAccidentInsuranceLifeInsurance' => LivingExpenseType::SicknessAccidentIncomeLifeInsurance->value,
            'telephoneInternetPayTVAndMediaStreamingSubscriptions' => LivingExpenseType::PayTvAndStreamingServices->value,
            'transport' => LivingExpenseType::PublicTransportAndParking->value,

            // These values are derived form the LivingExpenseCategory.@Description property to cater to MyCRM-Lixi
            'alchoholTobacco' => LivingExpenseType::OtherGeneralLiving->value,
            'bodyCorporate' => LivingExpenseType::BodyCorporateStrataLandTax->value,
            'buildingInsurance' => LivingExpenseType::HomeAndContentsInsurance->value,
            'childCare' => LivingExpenseType::OtherGeneralLiving->value,
            'cinemaConcertsMemberships' => LivingExpenseType::RecreationAndEntertainment->value,
            'clothingFootwear' => LivingExpenseType::ClothingAndPersonalCare->value,
            'contentsInsurance' => LivingExpenseType::HomeAndContentsInsurance->value,
            'cosmetics' => LivingExpenseType::ClothingAndPersonalCare->value,
            'councilRates' => LivingExpenseType::OwnerOccupiedCouncilRates->value,
            'diningOut' => LivingExpenseType::RecreationAndEntertainment->value,
            'dryCleaning' => LivingExpenseType::OtherGeneralLiving->value,
            'electricityGas' => LivingExpenseType::Electricity->value,
            'furnishingsElectrical' => LivingExpenseType::OtherGeneralLiving->value,
            'gambling' => LivingExpenseType::Gambling->value,
            'giftsMiscellaneous' => LivingExpenseType::OtherGeneralLiving->value,
            'gymSports' => LivingExpenseType::RecreationAndEntertainment->value,
            'higherEducationVocationalTrainingexcludingHECSHELP' => LivingExpenseType::HigherEducationAndCourses->value,
            'homeMobilePhone' => LivingExpenseType::PhoneAndInternet->value,
            'homeOperation' => LivingExpenseType::OwnerOccupiedPropertyMaintenance->value,
            'homeRepairs' => LivingExpenseType::OwnerOccupiedPropertyMaintenance->value,
            'incomeProtection' => LivingExpenseType::SicknessAccidentIncomeLifeInsurance->value,
            'internetPayTVMediaStreamingSubscriptions' => LivingExpenseType::PayTvAndStreamingServices->value,
            'lifeInsurance' => LivingExpenseType::SicknessAccidentIncomeLifeInsurance->value,
            'medicalHealth' => LivingExpenseType::MedicalAndHealth->value,
            'naturalTherapies' => LivingExpenseType::MedicalAndHealth->value,
            'personalCare' => LivingExpenseType::ClothingAndPersonalCare->value,
            'petrol' => LivingExpenseType::MotorVehicleFuel->value,
            'pets' => LivingExpenseType::PetCare->value,
            'privateSchoolCosts' => LivingExpenseType::PrivateSchooling->value,
            'publicSchoolCosts' => LivingExpenseType::PublicSchooling->value,
            'publicTransport' => LivingExpenseType::PublicTransportAndParking->value,
            'registration' => LivingExpenseType::MotorVehicleRegistration->value,
            'regularDonations' => LivingExpenseType::OtherGeneralLiving->value,
            'repairsMaintenance' => LivingExpenseType::OtherGeneralLiving->value,
            'runningCosts' => LivingExpenseType::OtherGeneralLiving->value,
            'taxiRideSharing' => LivingExpenseType::OtherGeneralLiving->value,
            'tollsParkingetc' => LivingExpenseType::PublicTransportAndParking->value,
            'travelHolidays' => LivingExpenseType::HolidaysAndTravel->value,
            'vehicleInsurance' => LivingExpenseType::MotorVehicleInsurance->value,
            'vehicleMaintenance' => LivingExpenseType::MotorVehicleMaintenance->value,
            'voluntarySuper' => LivingExpenseType::OtherGeneralLiving->value,
            'waterSewer' => LivingExpenseType::Water->value,
        ][$this->label] ?? LivingExpenseType::OtherGeneralLiving->value;
    }

    public function expenseKind(): ?string
    {
        return [
            // These values are derived from the LivingExpenseCategory.@Category property
            'bodyCorporateFeesStrataFeesAndLandTaxOnOwnerOccupiedPrincipalPlaceOfResidence' => '11-16',
            'childcare' => '11-16',
            'clothingAndPersonalCare' => '11-16',
            'education' => '11-16',
            'generalBasicInsurances' => '11-16',
            'groceries' => '11-16',
            'healthInsurance' => '11-16',
            'higherEducationVocationalTrainingAndProfessionalFees' => '11-16',
            'insurance' => '11-16',
            'investmentPropertyRunningCosts' => '11-16',
            'investmentPropertyUtilitiesRatesAndRelatedCosts' => '11-16',
            'landTaxOnOwnerOccupiedPrincipalPlaceOfResidence' => '11-16',
            'medicalAndHealth' => '11-16',
            'other' => '11-16',
            'ownerOccupiedPropertyUtilitiesRatesAndRelatedCosts' => '11-16',
            'petCare' => '11-16',
            'primaryResidenceOngoingRunningCosts' => '11-16',
            'primaryResidenceRunningCosts' => '11-16',
            'privateSchoolingAndTuition' => '11-16',
            'publicOrGovernmentPrimaryAndSecondaryEducation' => '11-16',
            'recreationAndEntertainment' => '11-16',
            'secondaryResidenceRunningCosts' => '11-16',
            'sicknessAndPersonalAccidentInsuranceLifeInsurance' => '11-16',
            'telephoneInternetPayTVAndMediaStreamingSubscriptions' => '11-16',
            'transport' => '11-16',

            // These values are derived form the LivingExpenseCategory.@Description property to cater to MyCRM-Lixi
            'alcoholTobacco' => '11-6',
            'bodyCorporate' => '11-6',
            'buildingInsurance' => '11-6',
            'childCare' => '11-6',
            'cinemaConcertsMemberships' => '11-6',
            'clothingFootwear' => '11-6',
            'contentsInsurance' => '11-6',
            'cosmetics' => '11-6',
            'councilRates' => '11-6',
            'diningOut' => '11-6',
            'dryCleaning' => '11-6',
            'electricityGas' => '11-6',
            'furnishingsElectrical' => '11-6',
            'gambling' => '11-6',
            'giftsMiscellaneous' => '11-6',
            'gymSports' => '11-6',
            'higherEducationVocationalTrainingexcludingHECSHELP' => '11-6',
            'homeMobilePhone' => '11-6',
            'homeOperation' => '11-6',
            'homeRepairs' => '11-6',
            'incomeProtection' => '11-6',
            'internetPayTVMediaStreamingSubscriptions' => '11-6',
            'lifeInsurance' => '11-6',
            'medicalHealth' => '11-6',
            'naturalTherapies' => '11-6',
            'personalCare' => '11-6',
            'petrol' => '11-6',
            'pets' => '11-6',
            'privateSchoolCosts' => '11-6',
            'publicSchoolCosts' => '11-6',
            'publicTransport' => '11-6',
            'registration' => '11-6',
            'regularDonations' => '11-6',
            'repairsMaintenance' => '11-6',
            'runningCosts' => '11-6',
            'taxiRideSharing' => '11-6',
            'tollsParkingetc' => '11-6',
            'travelHolidays' => '11-6',
            'vehicleInsurance' => '11-6',
            'vehicleMaintenance' => '11-6',
            'voluntarySuper' => '11-6',
            'waterSewer' => '11-6',
        ][$this->label] ?? null;
    }
}
