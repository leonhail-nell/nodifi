<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self bridgingInterest()
 * @method static self business()
 * @method static self commercialDevelopment()
 * @method static self computer()
 * @method static self construction()
 * @method static self consumerGoods()
 * @method static self creditCard()
 * @method static self debtConsolidation()
 * @method static self dentalExpenses()
 * @method static self depositAccount()
 * @method static self educationExpenses()
 * @method static self holidayExpenses()
 * @method static self homeDeposit()
 * @method static self homeEquity()
 * @method static self homeImprovements()
 * @method static self householdItems()
 * @method static self legalFees()
 * @method static self marine()
 * @method static self maritalSettlement()
 * @method static self medicalExpenses()
 * @method static self other()
 * @method static self overdraft()
 * @method static self payTaxes()
 * @method static self personalUse()
 * @method static self plantAndEquipment()
 * @method static self propertySettlement()
 * @method static self purchaseCaravan()
 * @method static self purchaseLandAndBuild()
 * @method static self purchaseRealEstate()
 * @method static self purchaseShares()
 * @method static self purchaseVehicle()
 * @method static self recreationExpenses()
 * @method static self refinanceHomeLoan()
 * @method static self refinanceOther()
 * @method static self refinanceVehicleLoan()
 * @method static self travelRequirements()
 * @method static self vehicleExpenses()
 * @method static self weddingExpenses()
 *
 * @method static bool isBridgingInterest(int|string $value = null)
 * @method static bool isBusiness(int|string $value = null)
 * @method static bool isCommercialDevelopment(int|string $value = null)
 * @method static bool isComputer(int|string $value = null)
 * @method static bool isConstruction(int|string $value = null)
 * @method static bool isConsumerGoods(int|string $value = null)
 * @method static bool isCreditCard(int|string $value = null)
 * @method static bool isDebtConsolidation(int|string $value = null)
 * @method static bool isDentalExpenses(int|string $value = null)
 * @method static bool isDepositAccount(int|string $value = null)
 * @method static bool isEducationExpenses(int|string $value = null)
 * @method static bool isHolidayExpenses(int|string $value = null)
 * @method static bool isHomeDeposit(int|string $value = null)
 * @method static bool isHomeEquity(int|string $value = null)
 * @method static bool isHomeImprovements(int|string $value = null)
 * @method static bool isHouseholdItems(int|string $value = null)
 * @method static bool isLegalFees(int|string $value = null)
 * @method static bool isMarine(int|string $value = null)
 * @method static bool isMaritalSettlement(int|string $value = null)
 * @method static bool isMedicalExpenses(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isOverdraft(int|string $value = null)
 * @method static bool isPayTaxes(int|string $value = null)
 * @method static bool isPersonalUse(int|string $value = null)
 * @method static bool isPlantAndEquipment(int|string $value = null)
 * @method static bool isPropertySettlement(int|string $value = null)
 * @method static bool isPurchaseCaravan(int|string $value = null)
 * @method static bool isPurchaseLandAndBuild(int|string $value = null)
 * @method static bool isPurchaseRealEstate(int|string $value = null)
 * @method static bool isPurchaseShares(int|string $value = null)
 * @method static bool isPurchaseVehicle(int|string $value = null)
 * @method static bool isRecreationExpenses(int|string $value = null)
 * @method static bool isRefinanceHomeLoan(int|string $value = null)
 * @method static bool isRefinanceOther(int|string $value = null)
 * @method static bool isRefinanceVehicleLoan(int|string $value = null)
 * @method static bool isTravelRequirements(int|string $value = null)
 * @method static bool isVehicleExpenses(int|string $value = null)
 * @method static bool isWeddingExpenses(int|string $value = null)
 */
class PurposeOfApplication extends Enum
{
    protected static function values(): array
    {
        return [
            'bridgingInterest' => 'Bridging Interest',
            'business' => 'Business',
            'commercialDevelopment' => 'Commercial Development',
            'computer' => 'Computer',
            'construction' => 'Construction',
            'consumerGoods' => 'Consumer Goods',
            'creditCard' => 'Credit Card',
            'debtConsolidation' => 'Debt Consolidation',
            'dentalExpenses' => 'Dental Expenses',
            'depositAccount' => 'Deposit Account',
            'educationExpenses' => 'Education Expenses',
            'holidayExpenses' => 'Holiday Expenses',
            'homeDeposit' => 'Home Deposit',
            'homeEquity' => 'Home Equity',
            'homeImprovements' => 'Home Improvements',
            'householdItems' => 'Household Items',
            'legalFees' => 'Legal Fees',
            'marine' => 'Marine',
            'maritalSettlement' => 'Marital Settlement',
            'medicalExpenses' => 'Medical Expenses',
            'other' => 'Other',
            'overdraft' => 'Overdraft',
            'payTaxes' => 'Pay Taxes',
            'personalUse' => 'Personal Use',
            'plantAndEquipment' => 'Plant and Equipment',
            'propertySettlement' => 'Property Settlement',
            'purchaseCaravan' => 'Purchase Caravan',
            'purchaseLandAndBuild' => 'Purchase Land and Build',
            'purchaseRealEstate' => 'Purchase Real Estate',
            'purchaseShares' => 'Purchase Shares',
            'purchaseVehicle' => 'Purchase Vehicle',
            'recreationExpenses' => 'Recreation Expenses',
            'refinanceHomeLoan' => 'Refinance Home Loan',
            'refinanceOther' => 'Refinance Other',
            'refinanceVehicleLoan' => 'Refinance Vehicle Loan',
            'travelRequirements' => 'Travel Requirements',
            'vehicleExpenses' => 'Vehicle Expenses',
            'weddingExpenses' => 'Wedding Expenses',
        ];
    }
}
