<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Controllers;

use App\ApplicationForms\Incomes\Data\Responses\BusinessIncomeData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Response as HttpResponse;

class GetBusinessIncomeController
{
    #[Operation('Get Business Income')]
    #[Tag(ApiGroup::ApplicationFormsIncomes->value)]
    #[Response(BusinessIncomeData::class)]
    public function __invoke(
        Application $application,
        Business $business,
    ) {
        $income = $business->businessIncome();

        abort_unless(
            filled($income),
            HttpResponse::HTTP_NOT_FOUND
        );

        return BusinessIncomeData::fromIncome($income);
    }
}
