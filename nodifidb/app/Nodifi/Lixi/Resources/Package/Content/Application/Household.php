<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Household\EducationExpenses;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Household\ExpenseDetails;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Household extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?EducationExpenses $educationExpenses;

    public ?ExpenseDetails $expenseDetails;

    public ?int $numberOfAdults;

    public ?int $numberOfDependants;

    public ?string $name;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\Household\Dependant[]|null */
    public ?array $dependant;
}
