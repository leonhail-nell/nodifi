<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Controllers;

use App\ApplicationForms\Incomes\Actions\SaveIncomeAdditionalPackage;
use App\ApplicationForms\Incomes\Actions\SaveIncomeBaseSalary;
use App\ApplicationForms\Incomes\Actions\SaveIncomeBusinessDetails;
use App\ApplicationForms\Incomes\Actions\SaveIncomeDetails;
use App\ApplicationForms\Incomes\Actions\SaveIncomeEmployerDetails;
use App\ApplicationForms\Incomes\Actions\SaveIncomeOverview;
use App\ApplicationForms\Incomes\Actions\SaveIncomeRentalDetails;
use App\ApplicationForms\Incomes\Actions\SaveIncomeSplit;
use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormData;
use App\ApplicationForms\Incomes\Requests\SaveIncomeRequest;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Support\Facades\Pipeline;

class CreateIncomeController
{
    #[Operation('Create Income')]
    #[Tag(ApiGroup::ApplicationFormsIncomes->value)]
    #[Request(SaveIncomeRequest::class)]
    #[Response(IncomeFormData::class)]
    public function __invoke(
        SaveIncomeRequest $request,
        Application $application,
        Person $person,
    ) {
        $income = $application->incomes()->save(Income::make([
            'kind_id' => (string) Kinds\Income::from($request->input('kind')),
            'income_situation' => (string) IncomeSituation::from($request->input('situation')),
        ]));

        $income->people()->save($person);

        return Pipeline::send($request->asTraveller($income))
            ->via('handle')
            ->through([
                SaveIncomeOverview::class,
                SaveIncomeDetails::class,
                SaveIncomeBaseSalary::class,
                SaveIncomeAdditionalPackage::class,
                SaveIncomeEmployerDetails::class,
                SaveIncomeBusinessDetails::class,
                SaveIncomeSplit::class,
                SaveIncomeRentalDetails::class,
            ])
            ->thenReturn()->response();
    }
}
