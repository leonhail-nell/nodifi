<?php

namespace App\Nodifi\Services;

use App\Models\Application\Application;
use App\Nodifi\Service;
use App\Traits\FinancialObjectsTotalCalculation;

class ApplicationSummaryService extends Service
{
    use FinancialObjectsTotalCalculation;

    protected $name = 'application-summary';

    public ?Application $application;

    protected function runService()
    {
        $this->application = Application::findOrFail($this->data('data.application-id'));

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
        
        $totalIncome = $this->application->people()->get()->mapWithKeys(function ($item) {
            return [$item->first_name.' '.$item->last_name => $this->getTotalIncome($item->incomes()->has('kind')->get())];
        })->toArray();
        
        $this->responseData = [
            'total-income' => $totalIncome,
            'total-expenses' => [
                'general-expense' => $this->totalGeneralExpenses(),
                'financial-expense' => $this->totalFinancialExpenses(),
            ],
            'total-surplus' => data_get($this->application, 'loan.actual_monthly_payments') ?: 0,
            'total-assets' => $totalAssets,
            'total-liabilities' => $totalLiabilities,
            'total-net-position' => ($totalAssets - $totalLiabilities),
        ];
    }
    
    private function totalGeneralExpenses()
    {
        return $this->getTotalExpenses($this->application->expenses()->has('kind')->doesnthave('liabilities')->get());
    }
    
    private function totalFinancialExpenses()
    {
        return $this->getTotalExpenses($this->application->expenses()->has('kind')
                                            ->whereHas('liabilities', fn ($query) => $query->has('kind'))
                                            ->get());
    }
}
