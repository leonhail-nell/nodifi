<?php

namespace App\Nodifi\Lixi\Actions;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;

class AssociateLiabilities extends LixiAction
{
    public function execute(): void
    {
        collect($this->getPackage()->application()->liability)
            ->reject(fn (Liability $liability) => $liability->isSecuredMortgage())
            ->each(function (Liability $liability) {
                /** @var \App\Models\Application\Liability $resource */
                $resource = $this->getApplication()->liabilities()->save(
                    Resources::getModel('liabilities')->forceFill($liability->toNodifi())
                );

                /** @var \App\Models\Application\Expense $expense */
                $expense = $this->getApplication()->expenses()->save(
                    Resources::getModel('expenses')->forceFill([
                        'kind_id' => optional($liability->type)->expenseKind(),
                        'payment_amount' => $liability->monthlyRepaymentAmount(),
                        'payment_frequency' => Frequency::monthly()->value,
                    ])
                );

                $expense->liabilities()->attach($resource);

                $liability
                    ->ownership()
                    ->filter(fn ($percent, $party) => $this->hasFamResource($party))
                    ->map(fn ($percent, $party) => Resources::getModel('people')->forceFill([
                        'id' => $this->getFamResource($party),
                    ]))
                    ->each(function (Person $person) use ($resource, $expense) {
                        $person->liabilities()->save($resource);
                        $person->expenses()->save($expense);
                    });
            });
    }
}
