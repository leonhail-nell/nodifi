<?php

namespace App\Nodifi;

use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Models\Application\Loan;
use App\Traits\FinancialObjectsTotalCalculation;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;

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

    public function summarise(Arrayable $resource, array $fieldsToFetch = []): array
    {
        return collect($resource->toArray())
            ->kebabKeys()
            ->map(fn ($value) => is_double($value) ? bcmul(1, $value, 2) : $value)
            ->when(! empty($fieldsToFetch), fn (Collection $fields) => $fields->only($fieldsToFetch))
            ->toArray();
    }

    public function totalCommission(array $fieldsToSum, string $prefix): array
    {
        $totalCommission = $this->getTotalCommission($this->loan, $fieldsToSum);

        return [$prefix.'-total-commission' => bcmul(1, $totalCommission, 2)];
    }

    private function totalMonthlyGeneralExpenses(): float
    {
        return $this->getTotalMonthlyExpenses(
            $this->application->expenses()
                ->has('kind')
                ->doesnthave('liabilities')
                ->get()
        );
    }

    private function totalMonthlyFinancialExpenses(): float
    {
        return $this->getTotalMonthlyExpenses(
            $this->application->expenses()
                ->has('kind')
                ->whereHas('liabilities', fn ($query) => $query->has('kind'))
                ->get()
        );
    }

    public function getFinancePosition(): array
    {
        $totalIncome = $this->application->people()->get()->mapWithKeys(function ($item) {
            $income = $this->getTotalMonthlyIncome($item->incomes()->has('kind')->get());

            return [$item->first_name.' '.$item->last_name => bcmul(1, $income, 2)];
        })->slice(0, 2)->toArray();

        $totalAssets = $this->getTotalAssetValue($this->application->assets()->has('kind')->get());
        $totalLiabilities = $this->getTotalLiabilities($this->application->liabilities()->has('kind')->get());
        $totalNetPosition = ($totalAssets - $totalLiabilities);
        $totalSurplus = data_get($this->application, 'loan.actual_monthly_payments') ?: 0;

        return [
            'servicing' => [
                'total-income' => $totalIncome,
                'total-expenses' => [
                    'general-expense' => bcmul(1, $this->totalMonthlyGeneralExpenses(), 2),
                    'financial-expense' => bcmul(1, $this->totalMonthlyFinancialExpenses(), 2),
                ],
                'total-surplus' => bcmul(1, $totalSurplus, 2),
            ],
            'asset-position' => [
                'total-assets' => bcmul(1, $totalAssets, 2),
                'total-liabilities' => bcmul(1, $totalLiabilities, 2),
                'total-net-position' => bcmul(1, $totalNetPosition, 2),
            ],
        ];
    }

    public function selectedLenderLogoWithLoanId(): array
    {
        abort_if(
            is_null(data_get($this->loan, 'selected_lender_quote_algorithm_slug')),
            400,
            'Unable to get the summary of this application. There are no selected lender.'
        );

        $lender = Lender::fromQuoteAlgorithmSlug(data_get($this->loan, 'selected_lender_quote_algorithm_slug'));

        return [
            'loans-id' => data_get($this->application, 'loan.id'),
            'selected-lender-logo' => data_get($lender, 'logo'),
        ];
    }
}
