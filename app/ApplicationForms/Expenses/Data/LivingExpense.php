<?php

declare(strict_types=1);

namespace App\ApplicationForms\Expenses\Data;

use App\BankStatements\Data\BankStatementsPayload\Payload;
use App\BankStatements\Enums\DecisionMetricId;
use App\Enums\LivingExpenseType;
use App\Models\Application as Models;
use App\Models\Application\BankStatementRequest;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;
use InvalidArgumentException;

class LivingExpense
{
    public function __construct(
        public Frequency $frequency,
        public Money $amount,
        public LivingExpenseType $type,
    ) {}

    public static function make(
        Frequency $frequency,
        Money $amount,
        LivingExpenseType $type,
    ): self {
        return new self(
            frequency: $frequency,
            amount: $amount,
            type: $type
        );
    }

    public static function fromLivingExpense(Models\LivingExpense $livingExpense): self
    {
        return new self(
            frequency: $livingExpense->frequency,
            amount: new Money($livingExpense->amount),
            type: $livingExpense->type
        );
    }

    public static function fromExpense(Models\Expense $expense, string $fieldName): self
    {
        return new self(
            frequency: Frequency::monthly(),
            amount: Money::make($expense->$fieldName),
            type: LivingExpenseType::fromExpense($fieldName)
        );
    }

    /**
     * @return \Illuminate\Support\Collection<array-key, \App\ApplicationForms\Expenses\Data\LivingExpense>
     */
    public static function fromBankStatementRequest(BankStatementRequest $request): Collection
    {
        throw_unless(
            $payload = $request->callback?->asDto(),
            new InvalidArgumentException("Cannot build living expense objects as the callback `{$request->callback?->id}` has no payload!")
        );

        return self::fromPayload($payload);
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Application\BankStatementRequest>  $requests
     * @return \Illuminate\Support\Collection<array-key, \App\ApplicationForms\Expenses\Data\LivingExpense>
     */
    public static function fromBankStatementRequests(Collection $requests): Collection
    {
        return $requests
            ->map(fn ($request) => $request->callback?->asDto())
            ->filter()
            ->values()
            ->map(self::fromPayload(...))
            ->reduce(function ($acc, $curr) {
                $newLivingExpenses = $curr->map(fn ($livingExpense) => $acc->contains->isType($livingExpense->type)
                    ? $livingExpense->merge($acc->first->isType($livingExpense->type))
                    : $livingExpense
                );

                return $acc
                    ->reject(fn ($livingExpense) => $newLivingExpenses->contains->isType($livingExpense->type))
                    ->merge($newLivingExpenses);
            }, collect());
    }

    /**
     * @return \Illuminate\Support\Collection<array-key, \App\ApplicationForms\Expenses\Data\LivingExpense>
     */
    public static function fromPayload(Payload $payload): Collection
    {
        return collect([
            new self(
                frequency: Frequency::monthly(),
                amount: $payload->findMetricAsMoney(
                    DecisionMetricId::UtilitiesMonthly
                ),
                type: LivingExpenseType::Electricity,
            ),
            new self(
                frequency: Frequency::monthly(),
                amount: $payload->findMetricAsMoney(
                    DecisionMetricId::TelecommunicationsMonthly
                ),
                type: LivingExpenseType::PhoneAndInternet,
            ),
            new self(
                frequency: Frequency::monthly(),
                amount: $payload->findMetricAsMoney(
                    DecisionMetricId::SubscriptionTVMonthly
                ),
                type: LivingExpenseType::PayTvAndStreamingServices,
            ),
            new self(
                frequency: Frequency::monthly(),
                amount: $payload->findMetricAsMoney(
                    DecisionMetricId::InsuranceDebitsOnlyMonthly
                ),
                type: LivingExpenseType::OtherInsurance,
            ),
            new self(
                frequency: Frequency::monthly(),
                amount: $payload->findMetricAsMoney(
                    DecisionMetricId::EducationMonthly,
                ),
                type: LivingExpenseType::PrivateSchooling,
            ),
            new self(
                frequency: Frequency::monthly(),
                amount: $payload->findMetricAsMoney(
                    DecisionMetricId::AutomotiveMonthly
                ),
                type: LivingExpenseType::MotorVehicleMaintenance,
            ),
            new self(
                frequency: Frequency::monthly(),
                amount: $payload->findMetricAsMoney(
                    DecisionMetricId::GroceriesMonthly
                ),
                type: LivingExpenseType::GroceriesFoodAndAlcohol,
            ),
            new self(
                frequency: Frequency::monthly(),
                amount: (new Money())->add(
                    $payload->findMetricAsMoney(DecisionMetricId::ChildrensRetailMonthly),
                    $payload->findMetricAsMoney(DecisionMetricId::PersonalCareMonthly),
                    $payload->findMetricAsMoney(DecisionMetricId::DepartmentStoresMonthly),
                    $payload->findMetricAsMoney(DecisionMetricId::OnlineRetailAndSubscriptionServicesMonthly),
                    $payload->findMetricAsMoney(DecisionMetricId::RetailMonthly),
                ),
                type: LivingExpenseType::ClothingAndPersonalCare,
            ),
            new self(
                frequency: Frequency::monthly(),
                amount: $payload->findMetricAsMoney(
                    DecisionMetricId::HealthMonthly
                ),
                type: LivingExpenseType::MedicalAndHealth,
            ),
            new self(
                frequency: Frequency::monthly(),
                amount: (new Money())->add(
                    $payload->findMetricAsMoney(DecisionMetricId::GymsAndOtherMembershipsMonthly),
                    $payload->findMetricAsMoney(DecisionMetricId::DiningOutMonthly),
                    $payload->findMetricAsMoney(DecisionMetricId::EntertainmentMonthly),
                ),
                type: LivingExpenseType::RecreationAndEntertainment
            ),
            new self(
                frequency: Frequency::monthly(),
                amount: $payload->findMetricAsMoney(
                    DecisionMetricId::TravelMonthly
                ),
                type: LivingExpenseType::HolidaysAndTravel,
            ),
            new self(
                frequency: Frequency::monthly(),
                amount: $payload->findMetricAsMoney(
                    DecisionMetricId::GamblingMonthlyDebitOnly
                ),
                type: LivingExpenseType::Gambling,
            ),
            new self(
                frequency: Frequency::monthly(),
                amount: $payload->findMetricAsMoney(
                    DecisionMetricId::TransportMonthly
                ),
                type: LivingExpenseType::PublicTransportAndParking,
            ),
            new self(
                frequency: Frequency::monthly(),
                amount: $payload->findMetricAsMoney(
                    DecisionMetricId::PetCareMonthly
                ),
                type: LivingExpenseType::PetCare,
            ),
            new self(
                frequency: Frequency::monthly(),
                amount: (new Money())->add(
                    $payload->findMetricAsMoney(DecisionMetricId::GovernmentAndCouncilServicesMonthly),
                    $payload->findMetricAsMoney(DecisionMetricId::DonationsMonthly),
                    $payload->findMetricAsMoney(DecisionMetricId::FinancialServicesMonthly),
                    $payload->findMetricAsMoney(DecisionMetricId::HomeImprovementMonthly),
                ),
                type: LivingExpenseType::OtherGeneralLiving,
            ),
        ]);
    }

    public function merge(LivingExpense $other): self
    {
        throw_unless(
            $this->isType($other->type),
            new InvalidArgumentException('Cannot merge living expenses of different types.'),
        );

        return new self(
            frequency: Frequency::monthly(),
            amount: $this
                ->monthlyAmount()
                ->add($other->monthlyAmount()),
            type: $this->type,
        );
    }

    public function monthlyAmount(): Money
    {
        return $this
            ->amount
            ->normaliseFrequency(
                current: $this->frequency,
                new: Frequency::monthly(),
            );
    }

    public function isType(LivingExpenseType $type): bool
    {
        return $this->type === $type;
    }
}
