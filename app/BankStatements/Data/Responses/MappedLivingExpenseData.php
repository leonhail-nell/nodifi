<?php

declare(strict_types=1);

namespace App\BankStatements\Data\Responses;

use App\ApplicationForms\Expenses\Data\LivingExpense;
use App\Data\Data;
use App\Enums\LivingExpenseType;
use App\Models\Application\BankStatementRequest;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class MappedLivingExpenseData extends Data
{
    public function __construct(
        public string $bankStatementRequestId,
        public string $title,
        public Money $electricity,
        public Money $phoneAndInternet,
        public Money $payTvAndStreamingServices,
        public Money $otherInsurance,
        public Money $privateSchooling,
        public Money $motorVehicleMaintenance,
        public Money $groceriesFoodAndAlcohol,
        public Money $clothingAndPersonalCare,
        public Money $medicalAndHealth,
        public Money $recreationAndEntertainment,
        public Money $holidaysAndTravel,
        public Money $gambling,
        public Money $publicTransportAndParking,
        public Money $petCare,
        public Money $otherGeneralLiving,
    ) {}

    /**
     * @param  Collection<array-key, BankStatementRequest>  $requests
     */
    public static function fromBankStatementRequests(Collection $requests): self
    {
        $mapped = LivingExpense::fromBankStatementRequests($requests);

        return new self(
            bankStatementRequestId: '',
            title: '',
            electricity: new Money($mapped->first->isType(LivingExpenseType::Electricity)?->amount),
            phoneAndInternet: new Money($mapped->first->isType(LivingExpenseType::PhoneAndInternet)?->amount),
            payTvAndStreamingServices: new Money($mapped->first->isType(LivingExpenseType::PayTvAndStreamingServices)?->amount),
            otherInsurance: new Money($mapped->first->isType(LivingExpenseType::OtherInsurance)?->amount),
            privateSchooling: new Money($mapped->first->isType(LivingExpenseType::PrivateSchooling)?->amount),
            motorVehicleMaintenance: new Money($mapped->first->isType(LivingExpenseType::MotorVehicleMaintenance)?->amount),
            groceriesFoodAndAlcohol: new Money($mapped->first->isType(LivingExpenseType::GroceriesFoodAndAlcohol)?->amount),
            clothingAndPersonalCare: new Money($mapped->first->isType(LivingExpenseType::ClothingAndPersonalCare)?->amount),
            medicalAndHealth: new Money($mapped->first->isType(LivingExpenseType::MedicalAndHealth)?->amount),
            recreationAndEntertainment: new Money($mapped->first->isType(LivingExpenseType::RecreationAndEntertainment)?->amount),
            holidaysAndTravel: new Money($mapped->first->isType(LivingExpenseType::HolidaysAndTravel)?->amount),
            gambling: new Money($mapped->first->isType(LivingExpenseType::Gambling)?->amount),
            publicTransportAndParking: new Money($mapped->first->isType(LivingExpenseType::PublicTransportAndParking)?->amount),
            petCare: new Money($mapped->first->isType(LivingExpenseType::PetCare)?->amount),
            otherGeneralLiving: new Money($mapped->first->isType(LivingExpenseType::OtherGeneralLiving)?->amount),
        );
    }
}
