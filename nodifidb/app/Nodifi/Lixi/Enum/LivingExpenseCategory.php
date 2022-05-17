<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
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
 * @method static self medicalAndHealth()
 * @method static self other()
 * @method static self ownerOccupiedPropertyUtilitiesRatesAndRelatedCosts()
 * @method static self petCare()
 * @method static self primaryResidenceRunningCosts()
 * @method static self privateSchoolingAndTuition()
 * @method static self publicOrGovernmentPrimaryAndSecondaryEducation()
 * @method static self recreationAndEntertainment()
 * @method static self secondaryResidenceRunningCosts()
 * @method static self sicknessAndPersonalAccidentInsuranceLifeInsurance()
 * @method static self telephoneInternetPayTVAndMediaStreamingSubscriptions()
 * @method static self transport()
 *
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
 * @method static bool isMedicalAndHealth(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isOwnerOccupiedPropertyUtilitiesRatesAndRelatedCosts(int|string $value = null)
 * @method static bool isPetCare(int|string $value = null)
 * @method static bool isPrimaryResidenceRunningCosts(int|string $value = null)
 * @method static bool isPrivateSchoolingAndTuition(int|string $value = null)
 * @method static bool isPublicOrGovernmentPrimaryAndSecondaryEducation(int|string $value = null)
 * @method static bool isRecreationAndEntertainment(int|string $value = null)
 * @method static bool isSecondaryResidenceRunningCosts(int|string $value = null)
 * @method static bool isSicknessAndPersonalAccidentInsuranceLifeInsurance(int|string $value = null)
 * @method static bool isTelephoneInternetPayTVAndMediaStreamingSubscriptions(int|string $value = null)
 * @method static bool isTransport(int|string $value = null)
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
            'medicalAndHealth' => 'Medical and health',
            'other' => 'Other',
            'ownerOccupiedPropertyUtilitiesRatesAndRelatedCosts' => 'Owner occupied property utilities, rates and related costs',
            'petCare' => 'Pet Care',
            'primaryResidenceRunningCosts' => 'Primary Residence Running Costs',
            'privateSchoolingAndTuition' => 'Private Schooling and Tuition',
            'publicOrGovernmentPrimaryAndSecondaryEducation' => 'Public or Government Primary and Secondary Education',
            'recreationAndEntertainment' => 'Recreation and entertainment',
            'secondaryResidenceRunningCosts' => 'Secondary Residence Running Costs',
            'sicknessAndPersonalAccidentInsuranceLifeInsurance' => 'Sickness and Personal Accident Insurance, Life Insurance',
            'telephoneInternetPayTVAndMediaStreamingSubscriptions' => 'Telephone, internet, pay TV and media streaming subscriptions',
            'transport' => 'Transport',
        ];
    }
}
