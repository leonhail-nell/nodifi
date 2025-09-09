<?php

namespace App\Nodifi\Serviceability\DataTransferObjects;

use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Enum\Values\State;
use App\Nodifi\Money\Money;
use App\Nodifi\Serviceability\Enum\RelationshipStatus;
use App\Nodifi\Serviceability\Enum\ResidentialStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Spatie\DataTransferObject\DataTransferObject;

class ServiceabilityInput extends DataTransferObject
{
    use Makeable;

    private const CREDIT_CARD_EXPENSE_MULTIPLIER = 0.04;

    private const MAXIMUM_NBS_PROPORTIONATE_SPLIT = 0.5;

    public int $applicants = 1;

    public Money $accommodationExpense;

    public Money $creditCardLimit;

    public int $dependantCount = 0;

    public Money $generalLivingDeclared;

    public Money $netMonthlyTotalIncomeNonBorrowingSpouse;

    public Money $netMonthlyTotalIncomePrimaryApplicant;

    public Money $netMonthlyTotalIncomeSecondaryApplicant;

    public Money $newCommitmentMonthlyPayment;

    public Money $otherLiabilityExpenses;

    public Money $ownerOccupiedMortgageBalance;

    public RelationshipStatus $relationshipStatus;

    public ResidentialStatus $residentialStatus;

    public State $state;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'accommodationExpense' => Money::make(data_get($parameters, 'accommodationExpense')),
            'creditCardLimit' => Money::make(data_get($parameters, 'creditCardLimit')),
            'dependantCount' => (int) data_get($parameters, 'dependantCount'),
            'generalLivingDeclared' => Money::make(data_get($parameters, 'generalLivingDeclared')),
            'netMonthlyTotalIncomeNonBorrowingSpouse' => Money::make(data_get($parameters, 'netMonthlyTotalIncomeNonBorrowingSpouse')),
            'netMonthlyTotalIncomePrimaryApplicant' => Money::make(data_get($parameters, 'netMonthlyTotalIncomePrimaryApplicant')),
            'netMonthlyTotalIncomeSecondaryApplicant' => Money::make(data_get($parameters, 'netMonthlyTotalIncomeSecondaryApplicant')),
            'newCommitmentMonthlyPayment' => Money::make(data_get($parameters, 'newCommitmentMonthlyPayment')),
            'otherLiabilityExpenses' => Money::make(data_get($parameters, 'otherLiabilityExpenses')),
            'ownerOccupiedMortgageBalance' => Money::make(data_get($parameters, 'ownerOccupiedMortgageBalance')),
            'relationshipStatus' => RelationshipStatus::from(data_get($parameters, 'relationshipStatus')),
            'residentialStatus' => ResidentialStatus::from(data_get($parameters, 'residentialStatus')),
            'state' => State::fromAbbreviation(data_get($parameters, 'state')),
        ]));
    }

    public static function fromRequest(Request $request): self
    {
        return new static(
            collect($request->all())
                ->mapWithKeys(fn ($value, $key) => [Str::camel($key) => $value])
                ->toArray()
        );
    }

    public function creditCardExpense(): Money
    {
        return $this->creditCardLimit->multipliedBy(static::CREDIT_CARD_EXPENSE_MULTIPLIER);
    }

    public function totalNetMonthlyIncome(): Money
    {
        return $this->netMonthlyTotalIncomePrimaryApplicant->add(
            $this->netMonthlyTotalIncomeSecondaryApplicant,
            $this->netMonthlyTotalIncomeNonBorrowingSpouse
        );
    }

    public function nonBorrowingSpouseIncomeSplit(): float
    {
        return (float) $this->netMonthlyTotalIncomeNonBorrowingSpouse->ratioOf(
            Money::make($this->netMonthlyTotalIncomePrimaryApplicant->toInteger())
        );
    }

    public function hemsProportionateSplitApplicable(): float
    {
        return (float) max(
            static::MAXIMUM_NBS_PROPORTIONATE_SPLIT,
            bcsub('1', (string) $this->nonBorrowingSpouseIncomeSplit(), 2)
        );
    }

    public function usedIncome(): Money
    {
        return $this
            ->netMonthlyTotalIncomePrimaryApplicant
            ->add($this->netMonthlyTotalIncomeSecondaryApplicant)
            ->add($this->netMonthlyTotalIncomeNonBorrowingSpouse->multipliedBy($this->hemsProportionateSplitApplicable()));
    }

    public function hasNonBorrowingSpouse(): bool
    {
        return $this->relationshipStatus->isPartnered()
            && $this->applicants === 1;
    }

    public function nonBorrowingSpouseIncomeEntered(): ?bool
    {
        if (! $this->hasNonBorrowingSpouse()) {
            return null;
        }

        return $this->netMonthlyTotalIncomeNonBorrowingSpouse->isGreaterThan(Money::make(0));
    }

    public function hemsReference(): string
    {
        return vsprintf('%s%s', [
            substr($this->relationshipStatus->label, 0, 1),
            $this->dependantCount,
        ]);
    }
}
