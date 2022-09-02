<?php

namespace App\Nodifi;

use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Models\Application\Loan;
use App\Traits\FinancialObjectsTotalCalculation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

abstract class ApplicationInfoService extends Service
{
    use FinancialObjectsTotalCalculation;

    public ?Application $application;
    public ?Loan $loan;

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
        return collect($resource)
                ->mapWithKeys(function ($value, $key) {
                    if (is_double($value)) {
                        $value = number_format($value, 2, '.', '');
                    }

                    return [Str::kebab(Str::camel($key)) => $value];
                })
                ->only($fieldsToFetch)
                ->toArray();
    }

    public function totalCommission(): array
    {
        $totalCommission = $this->getTotalCommission($this->loan);

        return ['total-commission' => number_format($totalCommission, 2, '.', '')];
    }

    public function totalGeneralExpenses(): float
    {
        return $this->getTotalExpenses($this->application->expenses()->has('kind')->doesnthave('liabilities')->get());
    }

    public function totalFinancialExpenses(): float
    {
        return $this->getTotalExpenses($this->application->expenses()->has('kind')
                                            ->whereHas('liabilities', fn ($query) => $query->has('kind'))
                                            ->get());
    }

    public function getFinancePosition(): array
    {
        $totalIncome = $this->application->people()->get()->mapWithKeys(function ($item) {
            $income = $this->getTotalIncome($item->incomes()->has('kind')->get());

            return [$item->first_name.' '.$item->last_name => number_format($income, 2, '.', '')];
        })->slice(0, 2)->toArray();

        $totalAssets = $this->getTotalAssets($this->application->assets()->has('kind')->get());
        $totalLiabilities = $this->getTotalLiabilities($this->application->liabilities()->has('kind')->get());
        $totalNetPosition = ($totalAssets - $totalLiabilities);
        $totalSurplus = data_get($this->application, 'loan.actual_monthly_payments') ?: 0;

        return [
            'servicing' => [
                'total-income' => $totalIncome,
                'total-expenses' => [
                    'general-expense' => number_format($this->totalGeneralExpenses(), 2, '.', ''),
                    'financial-expense' => number_format($this->totalFinancialExpenses(), 2, '.', ''),
                ],
                'total-surplus' => number_format($totalSurplus, 2, '.', ''),
            ],
            'asset-position' => [
                'total-assets' => number_format($totalAssets, 2, '.', ''),
                'total-liabilities' => number_format($totalLiabilities, 2, '.', ''),
                'total-net-position' => number_format($totalNetPosition, 2, '.', ''),
            ],
        ];
    }

    public function selectedLenderLogo(): array
    {
        abort_if(
            is_null(data_get($this->loan, 'selected_lender_quote_algorithm_slug')),
            400,
            'Unable to get the summary of this application. There are no selected lender.'
        );

        $lender = Lender::fromQuoteAlgorithmSlug(data_get($this->loan, 'selected_lender_quote_algorithm_slug'));

        return ['selected-lender-logo' => data_get($lender, 'logo')];
    }
}
