<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Controllers;

use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Models\Application\Person;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetIncomeController
{
    #[Operation('Get Income')]
    #[Tag(ApiGroup::ApplicationFormsIncomes->value)]
    #[Response(IncomeFormData::class)]
    public function __invoke(
        Application $application,
        Person $person,
        Income $income,
    ) {
        return IncomeFormData::fromIncome($income);
    }
}
