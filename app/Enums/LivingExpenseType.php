<?php

declare(strict_types=1);

namespace App\Enums;

use Illuminate\Support\Collection;

enum LivingExpenseType: string
{
    case BodyCorporateStrataLandTax = 'Body Corporate, Strata, Land Tax';

    case ClothingAndPersonalCare = 'Clothing and Personal Care';

    case EarlyChildhoodEducation = 'Early Childhood Education';

    case Electricity = 'Electricity';

    case FamilyMaintenance = 'Family Maintenance';

    case Gambling = 'Gambling';

    case Gas = 'Gas';

    case GroceriesFoodAndAlcohol = 'Groceries, Food, and Alcohol';

    case HealthInsurance = 'Health Insurance';

    case HigherEducationAndCourses = 'Higher Education and Courses';

    case HolidaysAndTravel = 'Holidays and Travel';

    case HomeAndContentsInsurance = 'Home and Contents Insurance';

    case InvestmentPropertyCouncilRates = 'Investment Property Council Rates';

    case InvestmentPropertyMaintenance = 'Investment Property Maintenance';

    case MedicalAndHealth = 'Medical and Health';

    case MotorVehicleFuel = 'Motor Vehicle Fuel';

    case MotorVehicleInsurance = 'Motor Vehicle Insurance';

    case MotorVehicleMaintenance = 'Motor Vehicle Maintenance';

    case MotorVehicleRegistration = 'Motor Vehicle Registration';

    case OtherGeneralLiving = 'Other General Living';

    case OtherInsurance = 'Other Insurance';

    case OtherVehicleFuel = 'Other Vehicle Fuel';

    case OtherVehicleInsurance = 'Other Vehicle Insurance';

    case OtherVehicleMaintenance = 'Other Vehicle Maintenance';

    case OtherVehicleRegistration = 'Other Vehicle Registration';

    case OwnerOccupiedCouncilRates = 'Owner Occupied Council Rates';

    case OwnerOccupiedPropertyMaintenance = 'Owner Occupied Property Maintenance';

    case PayTvAndStreamingServices = 'PayTV and Streaming Services';

    case PetCare = 'Pet Care';

    case PhoneAndInternet = 'Phone & Internet';

    case PrivateSchooling = 'Private Schooling';

    case PublicSchooling = 'Public Schooling';

    case PublicTransportAndParking = 'Public Transport and Parking';

    case RecreationAndEntertainment = 'Recreation and Entertainment';

    case SicknessAccidentIncomeLifeInsurance = 'Sickness, Accident, Income, Life Insurance';

    case VehicleRunningCosts = 'Vehicle Running Costs';

    case Water = 'Water';

    public static function fromName(string $name): self
    {
        return collect(self::cases())
            ->firstOrFail(fn ($case) => strtolower($case->name) === strtolower($name));
    }

    public static function fromExpense(string $field): self
    {
        return match ($field) {
            'living_food_and_clothing' => self::GroceriesFoodAndAlcohol,
            'living_transport' => self::MotorVehicleMaintenance,
            'living_utilities_and_rates' => self::Electricity,
            'living_lifestyle' => self::RecreationAndEntertainment,
            'living_tv_and_communications' => self::PhoneAndInternet,
            'living_child_care_fees' => self::EarlyChildhoodEducation,
            'living_family_maintenance' => self::FamilyMaintenance,
            'living_insurance' => self::HomeAndContentsInsurance,
            'living_education' => self::PublicSchooling,
            default => self::OtherGeneralLiving,
        };
    }

    /** @return \Illuminate\Support\Collection<self> */
    public static function propertyExpenses(): Collection
    {
        return collect([
            self::OwnerOccupiedPropertyMaintenance,
            self::OwnerOccupiedCouncilRates,
            self::InvestmentPropertyMaintenance,
            self::InvestmentPropertyCouncilRates,
            self::BodyCorporateStrataLandTax,
        ]);
    }

    /** @return \Illuminate\Support\Collection<self> */
    public static function utilitiesAndCommunications(): Collection
    {
        return collect([
            self::Electricity,
            self::Gas,
            self::Water,
            self::PhoneAndInternet,
            self::PayTvAndStreamingServices,
        ]);
    }

    /** @return \Illuminate\Support\Collection<self> */
    public static function insurances(): Collection
    {
        return collect([
            self::HomeAndContentsInsurance,
            self::MotorVehicleInsurance,
            self::OtherVehicleInsurance,
            self::HealthInsurance,
            self::SicknessAccidentIncomeLifeInsurance,
            self::OtherInsurance,
        ]);
    }

    /** @return \Illuminate\Support\Collection<self> */
    public static function education(): Collection
    {
        return collect([
            self::EarlyChildhoodEducation,
            self::PublicSchooling,
            self::PrivateSchooling,
            self::HigherEducationAndCourses,
        ]);
    }

    /** @return \Illuminate\Support\Collection<self> */
    public static function vehicleRunningCosts(): Collection
    {
        return collect([
            self::MotorVehicleRegistration,
            self::MotorVehicleMaintenance,
            self::MotorVehicleFuel,
            self::OtherVehicleRegistration,
            self::OtherVehicleMaintenance,
            self::OtherVehicleFuel,
        ]);
    }

    /** @return \Illuminate\Support\Collection<self> */
    public static function otherGeneralLiving(): Collection
    {
        return collect([
            self::GroceriesFoodAndAlcohol,
            self::ClothingAndPersonalCare,
            self::MedicalAndHealth,
            self::RecreationAndEntertainment,
            self::HolidaysAndTravel,
            self::Gambling,
            self::PublicTransportAndParking,
            self::PetCare,
            self::FamilyMaintenance,
            self::OtherGeneralLiving,
        ]);
    }
}
