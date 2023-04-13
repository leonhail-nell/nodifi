<?php

namespace App\Nodifi\Serviceability\Calculator\Concerns;

use App\Models\Central\HemServiceability;
use App\Nodifi\Money\Money;
use Illuminate\Support\Facades\App;

trait HasHemsLookup
{
    public function lenderId(): int
    {
        return $this->lender()->hemsLender();
    }

    public function applicableHems(): Money
    {
        return $this->hemServiceability()->applicableHems ?? Money::make(0);
    }

    public function appliesToInput(HemServiceability $hemServiceability): bool
    {
        return App::make($hemServiceability->getHemsScale(), [
            'combinedNetIncome' => $this->input->totalNetMonthlyIncome(),
            'state' => $this->input->state,
            'criteria' => $hemServiceability->hemLenderScaleCriteria->criteria,
        ])->applicable();
    }

    public function hemServiceability(): ?HemServiceability
    {
        return HemServiceability::query()
            ->where('lender_id', $this->lenderId())
            ->with([
                'hemLenderScaleCriteria.hemScaleCategory',
                'hemLenderFamilySituation.hemFamilySituation' => fn ($query) => $query->where([
                    'relationship_status' => $this->input->relationshipStatus,
                    ['dependants', '<=', $this->input->dependantCount],
                ]),
            ])
            ->whereHas('hemLenderFamilySituation.hemFamilySituation', fn ($query) => $query->where([
                'relationship_status' => $this->input->relationshipStatus,
                ['dependants', '<=', $this->input->dependantCount],
            ]))
            ->get()
            ->sortByDesc(fn (HemServiceability $hemServiceability) => $hemServiceability->hemLenderFamilySituation->hemFamilySituation->dependants)
            ->first(fn (HemServiceability $hemServiceability) => $this->appliesToInput($hemServiceability));
    }

    public function uncommittedMonthlyIncomePrimary(): Money
    {
        return $this
            ->input->netMonthlyTotalIncomePrimaryApplicant
            ->subtract(
                $this
                    ->input->newCommitmentMonthlyPayment
                    ->add($this->applicableAccommodationExpense())
                    ->add(Money::max(
                        $this->applicableHems(),
                        $this->input->generalLivingDeclared
                    ))
                    ->add($this->input->creditCardExpense())
                    ->add($this->input->otherLiabilityExpenses)
            );
    }

    public function uncommittedMonthlyIncomeWithJoint(): Money
    {
        return $this
            ->input->netMonthlyTotalIncomePrimaryApplicant
            ->add($this->input->netMonthlyTotalIncomeSecondaryApplicant)
            ->subtract(
                $this
                    ->input->newCommitmentMonthlyPayment
                    ->add($this->applicableAccommodationExpense())
                    ->add(Money::max(
                        $this->applicableHems(),
                        $this->input->generalLivingDeclared
                    ))
                    ->add($this->input->creditCardExpense())
                    ->add($this->input->otherLiabilityExpenses)
            );
    }

    public function uncommittedMonthlyIncomeWithNonBorrowingSpouse(): Money
    {
        return $this
            ->input->netMonthlyTotalIncomePrimaryApplicant
            ->subtract(
                $this
                    ->input->newCommitmentMonthlyPayment
                    ->add($this->applicableAccommodationExpense())
                    ->add(Money::max(
                        $this->applicableNbsHems(),
                        $this->input->generalLivingDeclared
                    ))
                    ->add($this->input->creditCardExpense())
                    ->add($this->input->otherLiabilityExpenses)
            );
    }
}
