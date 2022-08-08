<?php

namespace App\Nodifi\Lixi\Actions;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Business;
use App\Models\Application\Expense;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability as LixiLiability;
use App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;
use Illuminate\Support\Collection;

class AssociateLiabilities extends LixiAction
{
    public function execute(): void
    {
        collect($this->getPackage()->application()->liability)
            ->reject(fn (LixiLiability $liability) => $liability->isSecuredMortgage())
            ->reject(fn (LixiLiability $liability) => blank(optional($liability->type)->liabilityKind()))
            ->each(function (LixiLiability $lixiLiability) {
                /** @var \App\Models\Application\Liability $liability */
                $liability = $this->getApplication()->liabilities()->save(
                    Resources::getModel('liabilities')->forceFill($lixiLiability->toNodifi())
                );

                /** @var \App\Models\Application\Expense $expense */
                $expense = $this->getApplication()->expenses()->save(
                    Resources::getModel('expenses')->forceFill([
                        'kind_id' => $lixiLiability->type->expenseKind(),
                        'payment_amount' => $lixiLiability->monthlyRepaymentAmount(),
                        'payment_frequency' => Frequency::monthly()->value,
                    ])
                );

                $expense->liabilities()->attach($liability);

                $this->associateLiability($lixiLiability, $expense, $liability);
            });
    }

    private function associateLiability(
        LixiLiability $lixiLiability,
        Expense $expense,
        Liability $liability
    ): void {
        [$people, $businesses] = $lixiLiability->ownership()->keys()
            ->filter(fn ($party) => $this->hasFamResource($party))
            ->partition(function ($party) {
                return $this->getPackage()->resource($party) instanceof PersonApplicant;
            });

        $this->associatePeople($people, $liability, $expense);
        $this->associateBusinesses($businesses, $liability, $expense);
    }

    private function associatePeople(Collection $people, Liability $liability, Expense $expense): void
    {
        $people
            ->map(fn ($party) => Resources::getModel('people')->forceFill([
                'id' => $this->getFamResource($party),
            ]))
            ->each(function (Person $person) use ($liability, $expense) {
                $person->liabilities()->save($liability);
                $person->expenses()->save($expense);
            });
    }

    private function associateBusinesses(Collection $businesses, Liability $liability, Expense $expense): void
    {
        $businesses
            ->map(fn ($party) => Resources::getModel('businesses')->forceFill([
                'id' => $this->getFamResource($party),
            ]))
            ->each(function (Business $business) use ($liability, $expense) {
                $business->liabilities()->save($liability);
                $business->expenses()->save($expense);
            });
    }
}
