<?php

declare(strict_types=1);

namespace App\ApplicationForms\Expenses\Controllers;

use App\ApplicationForms\Expenses\Data\Responses\LivingExpenseData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetLivingExpensesForPersonController
{
    #[Operation('Get Living Expenses For Person')]
    #[Tag(ApiGroup::ApplicationFormsExpenses->value)]
    #[Response(LivingExpenseData::class)]
    public function __invoke(
        Application $application,
        Person $person,
    ) {
        return LivingExpenseData::fromPerson($person);
    }
}
