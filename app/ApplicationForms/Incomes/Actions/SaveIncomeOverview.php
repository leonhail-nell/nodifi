<?php

declare(strict_types=1);

namespace App\ApplicationForms\Incomes\Actions;

use App\ApplicationForms\Incomes\Data\Forms\IncomeForm\IncomeFormTraveller;
use App\Enums\YesNo;

class SaveIncomeOverview extends SaveIncomeAction
{
    public function __invoke(IncomeFormTraveller $traveller): IncomeFormTraveller
    {
        $traveller->income->update([
            'start_date' => $traveller->data->individualIncome->startDate,
            'end_date' => $traveller->data->individualIncome->endDate,
            'employment_on_probation' => YesNo::fromBooleanValue($traveller->data->individualIncome->onProbation)?->value,
            'employment_job_status' => (string) $traveller->data->individualIncome->employmentStatus,
            'job_title' => $traveller->data->individualIncome->jobTitle,
        ]);

        return $traveller;
    }
}
