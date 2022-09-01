<?php

namespace App\Nodifi;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use App\Traits\FinancialObjectsTotalCalculation;
use App\Nodifi\Service;
use App\Models\Application\Loan;
use App\Models\Application\Lender;
use App\Models\Application\Application;

abstract class ApplicationInfoService extends Service
{
    use FinancialObjectsTotalCalculation;
    
    public ?Application $application;
    public ?Loan $loan;

    public array $data;

    abstract protected function setResponseData();

    protected function runService()
    {
        $this->application = Application::with('loan')->where('guid', $this->data('data.application'))->firstOrFail();
        $this->loan = $this->application->loan;

        abort_unless(
            $this->application->accessible('update'),
            403,
            'Forbidden Access. You cannot run this service. You do not have access to this application.'
        );

        $this->setResponseData();

    }
    
    public function getResourceSummary(Model $resource, array $fieldsToFetch): array
    {
        return collect($resource)->mapWithKeys(fn ($value, $key) => [Str::kebab(Str::camel($key)) => $value])
                        ->only($fieldsToFetch)
                        ->toArray();
    }
    
    public function totalGeneralExpenses()
    {
        return $this->getTotalExpenses($this->application->expenses()->has('kind')->doesnthave('liabilities')->get());
    }

    public function totalFinancialExpenses()
    {
        return $this->getTotalExpenses($this->application->expenses()->has('kind')
                                            ->whereHas('liabilities', fn ($query) => $query->has('kind'))
                                            ->get());
    }
    
    public function getFinancePosition(): array
    {
        $totalIncome = $this->application->people()->get()->mapWithKeys(function ($item) {
            return [$item->first_name.' '.$item->last_name => $this->getTotalIncome($item->incomes()->has('kind')->get())];
        })->slice(0, 2)->toArray();
        
        return [
            'servicing' => [
                'total-income' => $totalIncome,
                'total-expenses' => [
                    'general-expense' => $this->totalGeneralExpenses(),
                    'financial-expense' => $this->totalFinancialExpenses(),
                ],
                'total-surplus' => data_get($this->application, 'loan.actual_monthly_payments') ?: 0,
            ],
            'asset-position' => [
                'total-assets' => $this->getTotalAssets($this->application->assets()->has('kind')->get()),
                'total-liabilities' => $this->getTotalLiabilities($this->application->liabilities()->has('kind')->get()),
            ],
        ];
    }
}
