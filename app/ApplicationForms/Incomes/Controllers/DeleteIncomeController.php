<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Controllers;

use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Models\Application\Person;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response as OpenApiResponse;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Response;

class DeleteIncomeController
{
    #[Operation('Delete Income')]
    #[Tag(ApiGroup::ApplicationFormsIncomes->value)]
    #[OpenApiResponse(status: Response::HTTP_NO_CONTENT)]
    public function __invoke(
        Application $application,
        Person $person,
        Income $income,
    ) {
        $income->delete();

        return response()->noContent();
    }
}
