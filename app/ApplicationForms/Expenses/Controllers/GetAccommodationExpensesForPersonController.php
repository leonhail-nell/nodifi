<?php

declare(strict_types=1);

namespace App\ApplicationForms\Expenses\Controllers;

use App\ApplicationForms\Expenses\Concerns\FiltersExpenses;
use App\ApplicationForms\Expenses\Data\Responses\ExpenseData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetAccommodationExpensesForPersonController
{
    use FiltersExpenses;

    #[Operation('Get Accommodation Expenses For Person')]
    #[Tag(ApiGroup::ApplicationFormsPeople->value)]
    #[Response(ExpenseData::class, isCollection: true)]
    public function __invoke(
        Application $application,
        Person $person,
    ) {
        return ExpenseData::collection($person
            ->expenses
            ->filter(fn ($expense) => $this->isAccommodationExpense($expense))
            ->values()
        );
    }
}
