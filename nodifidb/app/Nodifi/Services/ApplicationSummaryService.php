<?php

namespace App\Nodifi\Services;

use App\Models\Application\Application;
use App\Nodifi\Service;
use App\Traits\FinancialObjectsTotalCalculation;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ApplicationSummaryService extends Service
{
    use FinancialObjectsTotalCalculation;

    protected $name = 'application-summary';

    public ?Application $application;

    protected function runService()
    {
        $this->validate();

        $this->application = Application::find($this->data('data.application-id'));

        abort_if(
            $this->application->isCommercial(),
            400,
            'You cannot run this service. Your application must be Consumer Loan.'
        );

        abort_unless(
            $this->application->accessible('update'),
            403,
            'Forbidden Access. You cannot run this service. You do not own nor have access to this application.'
        );

        $totalAssets = $this->getTotalAssets($this->application->assets()->has('kind')->get());
        $totalLiabilities = $this->getTotalLiabilities($this->application->liabilities()->has('kind')->get());

        $this->responseData = [
            'total-income' => $this->getTotalIncome($this->application->getResourceHasPeopleParentParts('incomes', ['people'])),
            'total-expenses' => [
                'general-expense' => $this->getTotalExpenses($this->application->expenses()->has('kind')->doesnthave('liabilities')->get()),
                'financial-expense' => $this->getTotalExpenses($this->application->expenses()->has('kind')
                                                                                             ->whereHas('liabilities', fn ($query) => $query->has('kind'))
                                                                                             ->get()),
            ],
            'total-surplus' => $this->application->loan->actual_monthly_payments ?? 0,
            'total-assets' => $totalAssets,
            'total-liabilities' => $totalLiabilities,
            'total-net-position' => ($totalAssets - $totalLiabilities),
        ];
    }

    private function validate()
    {
        Validator::make($this->data('data'), [
            'application-id' => [
                'required',
                Rule::exists(Application::class, 'id'),
            ],
        ])->validate();

        return $this;
    }
}
