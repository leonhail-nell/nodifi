<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Household\EducationExpenses;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails;

class Household extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Household\Dependant[]|null */
    public ?array $dependant;

    public ?EducationExpenses $educationExpenses;

    public ?ExpenseDetails $expenseDetails;

    public ?string $name;

    public ?int $numberOfAdults;

    public ?int $numberOfDependants;

    public function toNodifi(): array
    {
        return [
            'number_of_dependants' => $this->numberOfDependants,
            'age_of_dependants' => collect($this->dependant)->pluck('age')->implode(','),
            'expenses' => $this->expenseDetails->toNodifi(),
        ];
    }
}
