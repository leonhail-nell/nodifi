<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Controllers;

use App\ApplicationForms\Incomes\Actions\CreateOrUpdatePersonIncome;
use App\ApplicationForms\Incomes\Actions\SaveIncomeAdditionalPackage;
use App\ApplicationForms\Incomes\Actions\SaveIncomeBaseSalary;
use App\ApplicationForms\Incomes\Actions\SaveIncomeBusinessDetails;
use App\ApplicationForms\Incomes\Actions\SaveIncomeDetails;
use App\ApplicationForms\Incomes\Actions\SaveIncomeEmployerDetails;
use App\ApplicationForms\Incomes\Actions\SaveIncomeOverview;
use App\ApplicationForms\Incomes\Actions\SaveIncomeRentalDetails;
use App\ApplicationForms\Incomes\Actions\SaveIncomeSplit;
use App\ApplicationForms\Incomes\Requests\SaveIncomeRequest;
use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\IncomeSituation;
use Illuminate\Support\Facades\Pipeline;

class UpdateIncomeController
{
    public function __invoke(
        SaveIncomeRequest $request,
        Application $application,
        Person $person,
        Income $income,
        CreateOrUpdatePersonIncome $createOrUpdateIncome,
    ) {
        $createOrUpdateIncome->__invoke(
            $person,
            Kinds\Income::from($request->input('kind')),
            IncomeSituation::from($request->input('situation')),
            $income
        );

        return Pipeline::send($request->asTraveller($income, $person))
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
