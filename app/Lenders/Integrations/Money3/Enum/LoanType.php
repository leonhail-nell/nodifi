<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Purchase as NodifiPurchase;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use Spatie\Enum\Enum;

/**
 * @method static self billsNonUtility()
 * @method static self boatPurchase()
 * @method static self busPurchase()
 * @method static self camperTrailerPurchase()
 * @method static self carPurchase()
 * @method static self carRepairs()
 * @method static self caravanPurchase()
 * @method static self dentalMedicalExpenses()
 * @method static self educationExpenses()
 * @method static self emergencyExpenses()
 * @method static self entertainmentLeisure()
 * @method static self familyAssistance()
 * @method static self holiday()
 * @method static self householdWhiteGoods()
 * @method static self landPurchase()
 * @method static self loanDebtConsolidation()
 * @method static self motorbikePurchase()
 * @method static self personalWatercraft()
 * @method static self professionalBusinessExpenses()
 * @method static self purchaseOfBoatAndAdditionalProducts()
 * @method static self purchaseOfBusAndAdditionalProducts()
 * @method static self purchaseOfCamperTrailerAndAdditionalProducts()
 * @method static self purchaseOfCarAndAdditionalProducts()
 * @method static self purchaseOfCaravanAndAdditionalProducts()
 * @method static self purchaseOfMotorbikeAndAdditionalProducts()
 * @method static self purchaseOfRideOnMowerAndAdditionalProducts()
 * @method static self purchaseOfTrailerAndAdditionalProducts()
 * @method static self purchaseOfTruckAndAdditionalProducts()
 * @method static self refinance()
 * @method static self rentBondMovingCosts()
 * @method static self repairsRenovations()
 * @method static self rideOnMowerPurchase()
 * @method static self scooterPurchase()
 * @method static self specialOccasion()
 * @method static self taxRefundAdvance()
 * @method static self tractorPurchase()
 * @method static self trailerPurchase()
 * @method static self travelExpenses()
 * @method static self truckPurchase()
 * @method static self vehicleExpenses()
 * @method static self vehiclePurchase()
 * @method static self vetExpenses()
 * @method static self workExpenses()
 * @method static self xmasLoan()
 * @method static self isBillsNonUtility(int|string $value = null)
 * @method static self isBoatPurchase(int|string $value = null)
 * @method static self isBusPurchase(int|string $value = null)
 * @method static self isCamperTrailerPurchase(int|string $value = null)
 * @method static self isCarPurchase(int|string $value = null)
 * @method static self isCarRepairs(int|string $value = null)
 * @method static self isCaravanPurchase(int|string $value = null)
 * @method static self isDentalMedicalExpenses(int|string $value = null)
 * @method static self isEducationExpenses(int|string $value = null)
 * @method static self isEmergencyExpenses(int|string $value = null)
 * @method static self isEntertainmentLeisure(int|string $value = null)
 * @method static self isFamilyAssistance(int|string $value = null)
 * @method static self isHoliday(int|string $value = null)
 * @method static self isHouseholdWhiteGoods(int|string $value = null)
 * @method static self isLandPurchase(int|string $value = null)
 * @method static self isLoanDebtConsolidation(int|string $value = null)
 * @method static self isMotorbikePurchase(int|string $value = null)
 * @method static self isPersonalWatercraft(int|string $value = null)
 * @method static self isProfessionalBusinessExpenses(int|string $value = null)
 * @method static self isPurchaseOfBoatAndAdditionalProducts(int|string $value = null)
 * @method static self isPurchaseOfBusAndAdditionalProducts(int|string $value = null)
 * @method static self isPurchaseOfCamperTrailerAndAdditionalProducts(int|string $value = null)
 * @method static self isPurchaseOfCarAndAdditionalProducts(int|string $value = null)
 * @method static self isPurchaseOfCaravanAndAdditionalProducts(int|string $value = null)
 * @method static self isPurchaseOfMotorbikeAndAdditionalProducts(int|string $value = null)
 * @method static self isPurchaseOfRideOnMowerAndAdditionalProducts(int|string $value = null)
 * @method static self isPurchaseOfTrailerAndAdditionalProducts(int|string $value = null)
 * @method static self isPurchaseOfTruckAndAdditionalProducts(int|string $value = null)
 * @method static self isRefinance(int|string $value = null)
 * @method static self isRentBondMovingCosts(int|string $value = null)
 * @method static self isRepairsRenovations(int|string $value = null)
 * @method static self isRideOnMowerPurchase(int|string $value = null)
 * @method static self isScooterPurchase(int|string $value = null)
 * @method static self isSpecialOccasion(int|string $value = null)
 * @method static self isTaxRefundAdvance(int|string $value = null)
 * @method static self isTractorPurchase(int|string $value = null)
 * @method static self isTrailerPurchase(int|string $value = null)
 * @method static self isTravelExpenses(int|string $value = null)
 * @method static self isTruckPurchase(int|string $value = null)
 * @method static self isVehicleExpenses(int|string $value = null)
 * @method static self isVehiclePurchase(int|string $value = null)
 * @method static self isVetExpenses(int|string $value = null)
 * @method static self isWorkExpenses(int|string $value = null)
 * @method static self isXmasLoan(int|string $value = null)
 */
class LoanType extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiPurchase::motorVehicle()->value => static::carPurchase()->value,
            NodifiPurchase::boatMoared()->value => static::boatPurchase()->value,
            NodifiPurchase::boatTrailered()->value => static::boatPurchase()->value,
            NodifiPurchase::camperTrailer()->value => static::camperTrailerPurchase()->value,
            NodifiPurchase::caravan()->value => static::caravanPurchase()->value,
            NodifiPurchase::horseFloat()->value => static::trailerPurchase()->value,
            NodifiPurchase::jetski()->value => static::personalWatercraft()->value,
            NodifiPurchase::lightTrailer()->value => static::trailerPurchase()->value,
            NodifiPurchase::marineEngine()->value => static::boatPurchase()->value,
            NodifiPurchase::motorbikeRoadRegistered()->value => static::motorbikePurchase()->value,
            NodifiPurchase::motorhome()->value => static::vehiclePurchase()->value,
            NodifiPurchase::trailBikeUnregistered()->value => static::motorbikePurchase()->value,
            NodifiPurchase::bus()->value => static::vehiclePurchase()->value,
            NodifiPurchase::crane()->value => static::truckPurchase()->value,
            NodifiPurchase::primeMover()->value => static::truckPurchase()->value,
            NodifiPurchase::rigidTruck45t()->value => static::truckPurchase()->value,
            NodifiPurchase::trailerTruck()->value => static::truckPurchase()->value,
            NodifiPurchase::agriculturalMachinery()->value => static::truckPurchase()->value,
            NodifiPurchase::yellowGoods()->value => static::truckPurchase()->value,
            NodifiPurchase::computerHardware()->value => static::professionalBusinessExpenses()->value,
            NodifiPurchase::industrialPlantLathesEtc()->value => static::professionalBusinessExpenses()->value,
            NodifiPurchase::materialHandlingForkLiftsEtc()->value => static::professionalBusinessExpenses()->value,
            NodifiPurchase::medicalEquipment()->value => static::professionalBusinessExpenses()->value,
            NodifiPurchase::officeEquipmentCopiersEtc()->value => static::professionalBusinessExpenses()->value,
            NodifiPurchase::POSSystems()->value => static::professionalBusinessExpenses()->value,
            PersonalLoanReason::debtConsolidation()->value => static::loanDebtConsolidation()->value,
            PersonalLoanReason::education()->value => static::educationExpenses()->value,
            PersonalLoanReason::funeralExpenses()->value => static::emergencyExpenses()->value,
            PersonalLoanReason::furnitureandAppliances()->value => static::householdWhiteGoods()->value,
            PersonalLoanReason::homeImprovements()->value => static::repairsRenovations()->value,
            PersonalLoanReason::medicalExpenses()->value => static::emergencyExpenses()->value,
            PersonalLoanReason::solarEnergy()->value => static::repairsRenovations()->value,
            PersonalLoanReason::taxDebt()->value => static::loanDebtConsolidation()->value,
            PersonalLoanReason::travel()->value => static::travelExpenses()->value,
            PersonalLoanReason::repairs()->value => static::repairsRenovations()->value,
            PersonalLoanReason::vehicleRepairs()->value => static::vehicleExpenses()->value,
            PersonalLoanReason::wedding()->value => static::specialOccasion()->value,
        ];
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'billsNonUtility' => 'Bills - Non Utility',
            'boatPurchase' => 'Boat purchase',
            'busPurchase' => 'Bus purchase',
            'camperTrailerPurchase' => 'Camper Trailer purchase',
            'carPurchase' => 'Car purchase',
            'carRepairs' => 'Car Repairs',
            'caravanPurchase' => 'Caravan purchase',
            'dentalMedicalExpenses' => 'Dental/Medical Expenses',
            'educationExpenses' => 'Education Expenses',
            'emergencyExpenses' => 'Emergency Expenses',
            'entertainmentLeisure' => 'Entertainment/Leisure',
            'familyAssistance' => 'Family Assistance',
            'holiday' => 'Holiday',
            'householdWhiteGoods' => 'Household/White Goods',
            'landPurchase' => 'Land Purchase',
            'loanDebtConsolidation' => 'Loan/Debt Consolidation',
            'motorbikePurchase' => 'Motorbike purchase',
            'personalWatercraft' => 'Personal Water Craft',
            'professionalBusinessExpenses' => 'Professional/Business Expenses',
            'purchaseOfBoatAndAdditionalProducts' => 'Purchase of boat and additional products',
            'purchaseOfBusAndAdditionalProducts' => 'Purchase of bus and additional products',
            'purchaseOfCamperTrailerAndAdditionalProducts' => 'Purchase of camper trailer and additional products',
            'purchaseOfCarAndAdditionalProducts' => 'Purchase of car and additional products',
            'purchaseOfCaravanAndAdditionalProducts' => 'Purchase of caravan and additional products',
            'purchaseOfMotorbikeAndAdditionalProducts' => 'Purchase of motorbike and additional products',
            'purchaseOfRideOnMowerAndAdditionalProducts' => 'Purchase of Ride on Mower and additional products',
            'purchaseOfTrailerAndAdditionalProducts' => 'Purchase of trailer and additional products',
            'purchaseOfTruckAndAdditionalProducts' => 'Purchase of truck and additional products',
            'refinance' => 'Refinance',
            'rentBondMovingCosts' => 'Rent/Bond/Moving Costs',
            'repairsRenovations' => 'Repairs/Renovations',
            'rideOnMowerPurchase' => 'Ride on Mower purchase',
            'scooterPurchase' => 'Scooter purchase',
            'specialOccasion' => 'Special Occasion',
            'taxRefundAdvance' => 'Tax Refund Advance',
            'tractorPurchase' => 'Tractor purchase',
            'trailerPurchase' => 'Trailer purchase',
            'travelExpenses' => 'Travel Expenses',
            'truckPurchase' => 'Truck purchase',
            'vehicleExpenses' => 'Vehicle Expenses',
            'vehiclePurchase' => 'Vehicle Purchase',
            'vetExpenses' => 'Vet Expenses',
            'workExpenses' => 'Work Expenses',
            'xmasLoan' => 'Xmas Loan',
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiPurchase::class;
    }
}
