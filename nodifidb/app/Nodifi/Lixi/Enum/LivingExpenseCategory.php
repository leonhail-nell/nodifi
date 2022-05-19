<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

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
    public function toNodifi(): ?string
    {
        return Arr::get([
            'bodyCorporateFeesStrataFeesAndLandTaxOnOwnerOccupiedPrincipalPlaceOfResidence' => 'living-utilities-and-rates',
            'childcare' => 'living-child-care-fees',
            'clothingAndPersonalCare' => 'living-food-and-clothing',
            'education' => 'living-education',
            'generalBasicInsurances' => 'living-insurance',
            'groceries' => 'living-food-and-clothing',
            'healthInsurance' => 'living-insurance',
            'higherEducationVocationalTrainingAndProfessionalFees' => 'living-education',
            'insurance' => 'living-insurance',
            'investmentPropertyRunningCosts' => 'living-other-living-expenses',
            'investmentPropertyUtilitiesRatesAndRelatedCosts' => 'living-utilities-and-rates',
            'medicalAndHealth' => 'living-lifestyle',
            'other' => 'living-other-living-expenses',
            'ownerOccupiedPropertyUtilitiesRatesAndRelatedCosts' => 'living-utilities-and-rates',
            'petCare' => 'living-lifestyle',
            'primaryResidenceRunningCosts' => 'living-running-costs',
            'privateSchoolingAndTuition' => 'living-education',
            'publicOrGovernmentPrimaryAndSecondaryEducation' => 'living-education',
            'recreationAndEntertainment' => 'living-lifestyle',
            'secondaryResidenceRunningCosts' => 'living-running-costs',
            'sicknessAndPersonalAccidentInsuranceLifeInsurance' => 'living-lifestyle',
            'telephoneInternetPayTVAndMediaStreamingSubscriptions' => 'living-tv-and-communications',
            'transport' => 'living-transport',
        ], $this->label) ?: $this->value;
    }

    public function expense(): ?string
    {
        return Arr::get([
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
            'medicalAndHealth' => '11-16',
            'other' => '11-16',
            'ownerOccupiedPropertyUtilitiesRatesAndRelatedCosts' => '11-16',
            'petCare' => '11-16',
            'primaryResidenceRunningCosts' => '11-16',
            'privateSchoolingAndTuition' => '11-16',
            'publicOrGovernmentPrimaryAndSecondaryEducation' => '11-16',
            'recreationAndEntertainment' => '11-16',
            'secondaryResidenceRunningCosts' => '11-16',
            'sicknessAndPersonalAccidentInsuranceLifeInsurance' => '11-16',
            'telephoneInternetPayTVAndMediaStreamingSubscriptions' => '11-16',
            'transport' => '11-16',
        ], $this->label);
    }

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
