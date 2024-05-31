<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Controllers;

use App\ApplicationForms\Incomes\Data\Responses\IncomeData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetIncomeController
{
    #[Operation('Get Income')]
    #[Tag(ApiGroup::Incomes->value)]
    #[Response(IncomeData::class)]
    public function __invoke(
        Application $application,
        Income $income,
    ) {
        return IncomeData::fromIncome($income);
    }
}
