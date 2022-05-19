<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self alimonyOrMaintenancePayments()
 * @method static self ambulanceInsurance()
 * @method static self animalPurchases()
 * @method static self annuitiesIncome()
 * @method static self capitalBuildingCosts()
 * @method static self childCare()
 * @method static self childSupportPaymentIncome()
 * @method static self clothingAndAccessories()
 * @method static self contractedRecreationalMembershipsAndSubscriptions()
 * @method static self creditCardRepayments()
 * @method static self dishonourFeesAndFines()
 * @method static self dividendsIncome()
 * @method static self financeRepaymentsExcludingMortgagesAndCreditCards()
 * @method static self financialInstitutionChargesFeesAndRelatedDutiesAndTaxes()
 * @method static self foreignSourcedIncome()
 * @method static self gambling()
 * @method static self giftsAndDonations()
 * @method static self governmentBenefits()
 * @method static self governmentBenefitsAbstudy()
 * @method static self governmentBenefitsAgePension()
 * @method static self governmentBenefitsAustudy()
 * @method static self governmentBenefitsCarerPayment()
 * @method static self governmentBenefitsCrisisPayment()
 * @method static self governmentBenefitsDisabilitySupportPension()
 * @method static self governmentBenefitsFamilyAllowance()
 * @method static self governmentBenefitsMobilityAllowance()
 * @method static self governmentBenefitsNewstart()
 * @method static self governmentBenefitsOther()
 * @method static self governmentBenefitsParentingPayment()
 * @method static self governmentBenefitsWidowsAllowance()
 * @method static self governmentBenefitsYouthAllowance()
 * @method static self groceries()
 * @method static self HECS()
 * @method static self higherEducation()
 * @method static self holidaysTravelAndAccommodation()
 * @method static self hospitalMedicalAndDentalInsurance()
 * @method static self houseAndContentsInsurance()
 * @method static self householdServices()
 * @method static self householdAndGardenFurnishingsAndEquipment()
 * @method static self incomeTax()
 * @method static self interestIncome()
 * @method static self investmentExpenses()
 * @method static self jewelleryAndWatches()
 * @method static self lifeInsurance()
 * @method static self medicalAndHealth()
 * @method static self mortgageRepayments()
 * @method static self netSalary()
 * @method static self nursingHomeCharges()
 * @method static self other()
 * @method static self otherIncome()
 * @method static self otherInsurance()
 * @method static self personalCare()
 * @method static self privatePensionIncome()
 * @method static self privateSchoolingExpenses()
 * @method static self professionalServicesUnionAndAssociationFees()
 * @method static self propertyMaintenance()
 * @method static self publicOrGovernmentPrimaryAndSecondaryEducation()
 * @method static self purchaseOfProperty()
 * @method static self recreationAndEntertainment()
 * @method static self rentPayments()
 * @method static self rentalIncome()
 * @method static self sicknessAndPersonalAccidentInsurance()
 * @method static self strataFees()
 * @method static self superannuationIncome()
 * @method static self superannuationPayments()
 * @method static self taxRefund()
 * @method static self taxAndGovernmentFeesAndPayments()
 * @method static self telephoneInternetPayTVAndMediaStreamingSubscriptions()
 * @method static self transport()
 * @method static self utilities()
 * @method static self vehicleInsurance()
 * @method static self vehiclePurchase()
 * @method static self workersCompensationIncome()
 *
 * @method static bool isAlimonyOrMaintenancePayments(int|string $value = null)
 * @method static bool isAmbulanceInsurance(int|string $value = null)
 * @method static bool isAnimalPurchases(int|string $value = null)
 * @method static bool isAnnuitiesIncome(int|string $value = null)
 * @method static bool isCapitalBuildingCosts(int|string $value = null)
 * @method static bool isChildCare(int|string $value = null)
 * @method static bool isChildSupportPaymentIncome(int|string $value = null)
 * @method static bool isClothingAndAccessories(int|string $value = null)
 * @method static bool isContractedRecreationalMembershipsAndSubscriptions(int|string $value = null)
 * @method static bool isCreditCardRepayments(int|string $value = null)
 * @method static bool isDishonourFeesAndFines(int|string $value = null)
 * @method static bool isDividendsIncome(int|string $value = null)
 * @method static bool isFinanceRepaymentsExcludingMortgagesAndCreditCards(int|string $value = null)
 * @method static bool isFinancialInstitutionChargesFeesAndRelatedDutiesAndTaxes(int|string $value = null)
 * @method static bool isForeignSourcedIncome(int|string $value = null)
 * @method static bool isGambling(int|string $value = null)
 * @method static bool isGiftsAndDonations(int|string $value = null)
 * @method static bool isGovernmentBenefits(int|string $value = null)
 * @method static bool isGovernmentBenefitsAbstudy(int|string $value = null)
 * @method static bool isGovernmentBenefitsAgePension(int|string $value = null)
 * @method static bool isGovernmentBenefitsAustudy(int|string $value = null)
 * @method static bool isGovernmentBenefitsCarerPayment(int|string $value = null)
 * @method static bool isGovernmentBenefitsCrisisPayment(int|string $value = null)
 * @method static bool isGovernmentBenefitsDisabilitySupportPension(int|string $value = null)
 * @method static bool isGovernmentBenefitsFamilyAllowance(int|string $value = null)
 * @method static bool isGovernmentBenefitsMobilityAllowance(int|string $value = null)
 * @method static bool isGovernmentBenefitsNewstart(int|string $value = null)
 * @method static bool isGovernmentBenefitsOther(int|string $value = null)
 * @method static bool isGovernmentBenefitsParentingPayment(int|string $value = null)
 * @method static bool isGovernmentBenefitsWidowsAllowance(int|string $value = null)
 * @method static bool isGovernmentBenefitsYouthAllowance(int|string $value = null)
 * @method static bool isGroceries(int|string $value = null)
 * @method static bool isHECS(int|string $value = null)
 * @method static bool isHigherEducation(int|string $value = null)
 * @method static bool isHolidaysTravelAndAccommodation(int|string $value = null)
 * @method static bool isHospitalMedicalAndDentalInsurance(int|string $value = null)
 * @method static bool isHouseAndContentsInsurance(int|string $value = null)
 * @method static bool isHouseholdServices(int|string $value = null)
 * @method static bool isHouseholdAndGardenFurnishingsAndEquipment(int|string $value = null)
 * @method static bool isIncomeTax(int|string $value = null)
 * @method static bool isInterestIncome(int|string $value = null)
 * @method static bool isInvestmentExpenses(int|string $value = null)
 * @method static bool isJewelleryAndWatches(int|string $value = null)
 * @method static bool isLifeInsurance(int|string $value = null)
 * @method static bool isMedicalAndHealth(int|string $value = null)
 * @method static bool isMortgageRepayments(int|string $value = null)
 * @method static bool isNetSalary(int|string $value = null)
 * @method static bool isNursingHomeCharges(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isOtherIncome(int|string $value = null)
 * @method static bool isOtherInsurance(int|string $value = null)
 * @method static bool isPersonalCare(int|string $value = null)
 * @method static bool isPrivatePensionIncome(int|string $value = null)
 * @method static bool isPrivateSchoolingExpenses(int|string $value = null)
 * @method static bool isProfessionalServicesUnionAndAssociationFees(int|string $value = null)
 * @method static bool isPropertyMaintenance(int|string $value = null)
 * @method static bool isPublicOrGovernmentPrimaryAndSecondaryEducation(int|string $value = null)
 * @method static bool isPurchaseOfProperty(int|string $value = null)
 * @method static bool isRecreationAndEntertainment(int|string $value = null)
 * @method static bool isRentPayments(int|string $value = null)
 * @method static bool isRentalIncome(int|string $value = null)
 * @method static bool isSicknessAndPersonalAccidentInsurance(int|string $value = null)
 * @method static bool isStrataFees(int|string $value = null)
 * @method static bool isSuperannuationIncome(int|string $value = null)
 * @method static bool isSuperannuationPayments(int|string $value = null)
 * @method static bool isTaxRefund(int|string $value = null)
 * @method static bool isTaxAndGovernmentFeesAndPayments(int|string $value = null)
 * @method static bool isTelephoneInternetPayTVAndMediaStreamingSubscriptions(int|string $value = null)
 * @method static bool isTransport(int|string $value = null)
 * @method static bool isUtilities(int|string $value = null)
 * @method static bool isVehicleInsurance(int|string $value = null)
 * @method static bool isVehiclePurchase(int|string $value = null)
 * @method static bool isWorkersCompensationIncome(int|string $value = null)
 */
class AggregatedTransactionsCategoryType extends Enum
{
    protected static function values(): array
    {
        return [
            'alimonyOrMaintenancePayments' => 'Alimony or Maintenance Payments',
            'ambulanceInsurance' => 'Ambulance Insurance',
            'animalPurchases' => 'Animal Purchases',
            'annuitiesIncome' => 'Annuities Income',
            'capitalBuildingCosts' => 'Capital Building Costs',
            'childCare' => 'Child Care',
            'childSupportPaymentIncome' => 'Child Support Payment Income',
            'clothingAndAccessories' => 'Clothing and Accessories',
            'contractedRecreationalMembershipsAndSubscriptions' => 'Contracted Recreational Memberships and Subscriptions',
            'creditCardRepayments' => 'Credit Card Repayments',
            'dishonourFeesAndFines' => 'Dishonour Fees and Fines',
            'dividendsIncome' => 'Dividends Income',
            'financeRepaymentsExcludingMortgagesAndCreditCards' => 'Finance Repayments Excluding Mortgages and Credit Cards',
            'financialInstitutionChargesFeesAndRelatedDutiesAndTaxes' => 'Financial Institution Charges, Fees and Related Duties and Taxes',
            'foreignSourcedIncome' => 'Foreign Sourced Income',
            'gambling' => 'Gambling',
            'giftsAndDonations' => 'Gifts and Donations',
            'governmentBenefits' => 'Government Benefits',
            'governmentBenefitsAbstudy' => 'Government Benefits - Abstudy',
            'governmentBenefitsAgePension' => 'Government Benefits - Age Pension',
            'governmentBenefitsAustudy' => 'Government Benefits - Austudy',
            'governmentBenefitsCarerPayment' => 'Government Benefits - Carer Payment',
            'governmentBenefitsCrisisPayment' => 'Government Benefits - Crisis Payment',
            'governmentBenefitsDisabilitySupportPension' => 'Government Benefits - Disability Support Pension',
            'governmentBenefitsFamilyAllowance' => 'Government Benefits - Family Allowance',
            'governmentBenefitsMobilityAllowance' => 'Government Benefits - Mobility Allowance',
            'governmentBenefitsNewstart' => 'Government Benefits - Newstart',
            'governmentBenefitsOther' => 'Government Benefits - Other',
            'governmentBenefitsParentingPayment' => 'Government Benefits - Parenting Payment',
            'governmentBenefitsWidowsAllowance' => 'Government Benefits - Widows Allowance',
            'governmentBenefitsYouthAllowance' => 'Government Benefits - Youth Allowance',
            'groceries' => 'Groceries',
            'higherEducation' => 'Higher Education',
            'holidaysTravelAndAccommodation' => 'Holidays, Travel and Accommodation',
            'hospitalMedicalAndDentalInsurance' => 'Hospital, Medical and Dental Insurance',
            'houseAndContentsInsurance' => 'House and Contents Insurance',
            'householdServices' => 'Household Services',
            'householdAndGardenFurnishingsAndEquipment' => 'Household and Garden Furnishings and Equipment',
            'incomeTax' => 'Income Tax',
            'interestIncome' => 'Interest Income',
            'investmentExpenses' => 'Investment Expenses',
            'jewelleryAndWatches' => 'Jewellery and Watches',
            'lifeInsurance' => 'Life Insurance',
            'medicalAndHealth' => 'Medical and Health',
            'mortgageRepayments' => 'Mortgage Repayments',
            'netSalary' => 'Net Salary',
            'nursingHomeCharges' => 'Nursing Home Charges',
            'other' => 'Other',
            'otherIncome' => 'Other Income',
            'otherInsurance' => 'Other Insurance',
            'personalCare' => 'Personal Care',
            'privatePensionIncome' => 'Private Pension Income',
            'privateSchoolingExpenses' => 'Private Schooling Expenses',
            'professionalServicesUnionAndAssociationFees' => 'Professional Services, Union and Association Fees',
            'propertyMaintenance' => 'Property Maintenance',
            'publicOrGovernmentPrimaryAndSecondaryEducation' => 'Public or Government Primary and Secondary Education',
            'purchaseOfProperty' => 'Purchase of Property',
            'recreationAndEntertainment' => 'Recreation and Entertainment',
            'rentPayments' => 'Rent Payments',
            'rentalIncome' => 'Rental Income',
            'sicknessAndPersonalAccidentInsurance' => 'Sickness and Personal Accident Insurance',
            'strataFees' => 'Strata Fees',
            'superannuationIncome' => 'Superannuation Income',
            'superannuationPayments' => 'Superannuation Payments',
            'taxRefund' => 'Tax Refund',
            'taxAndGovernmentFeesAndPayments' => 'Tax and Government Fees and Payments',
            'telephoneInternetPayTVAndMediaStreamingSubscriptions' => 'Telephone, Internet, Pay TV and Media Streaming Subscriptions',
            'transport' => 'Transport',
            'utilities' => 'Utilities',
            'vehicleInsurance' => 'Vehicle Insurance',
            'vehiclePurchase' => 'Vehicle Purchase',
            'workersCompensationIncome' => 'Workers Compensation Income',
        ];
    }
}
