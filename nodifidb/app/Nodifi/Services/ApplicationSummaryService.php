<?php

namespace App\Nodifi\Services;

use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Models\Application\Loan;
use App\Nodifi\Service;
use App\Traits\ApplicationSummaryDetails;

class ApplicationSummaryService extends Service
{
    use ApplicationSummaryDetails;

    protected $name = 'application-summary';

    public ?Application $application;
    public ?Loan $loan;

    protected function runService()
    {
        $this->application = Application::with('loan')->where('guid', $this->data('data.application'))->firstOrFail();
        $this->loan = $this->application->loan;

        abort_unless(
            $this->application->accessible('update'),
            403,
            'Forbidden Access. You cannot run this service. You do not have access to this application.'
        );

        $keyInfo = $this->summarise($this->application, [
            'submitted-to-assister-date',
            'approval-condition',
            'approval-date',
            'settlement-date',
            'settlement-docs-req',
            'updated-at',
            'credit-officer-name',
            'settlement-officer-name',
        ]);

        $totalCommission = $this->getTotalCommission($this->loan);

        $keyInfo = array_merge($keyInfo, ['total-commission' => bcmul(1, $totalCommission, 2)]);

        $loanDetails = $this->summarise($this->loan, [
            'actual-required-loan-amount',
            'actual-base-rate',
            'actual-payment-frequency',
            'actual-broker-fee',
            'actual-customer-rate',
            'budgeted-payment-amount',
            'actual-term-months',
            'actual-bank-fees',
            'actual-broker-commission-inc-gst',
            'actual-monthly-payments',
            'actual-balloon',
            'actual-payment-terms',
        ]);

        $lender = Lender::fromQuoteAlgorithmSlug(data_get($this->loan, 'selected_lender_quote_algorithm_slug'));

        $loanDetails = array_merge([
            'loans-id' => data_get($this->loan, 'id'),
            'selected-lender-logo' => data_get($lender, 'logo'),
        ], $loanDetails);

        $this->responseData = [
            'key-information' => $keyInfo,
            'loan-details' => $loanDetails,
        ];

        if ($this->application->isConsumer()) {
            $totalIncome = $this->application->people()->get()->mapWithKeys(function ($item) {
                $income = $this->getTotalMonthlyIncome($item->incomes()->has('kind')->get());

                return [$item->first_name.' '.$item->last_name => bcmul(1, $income, 2)];
            })->slice(0, 2)->toArray();

            $totalAssets = $this->getTotalAssetValue($this->application->assets()->has('kind')->get());
            $totalLiabilities = $this->getTotalLiabilities($this->application->liabilities()->has('kind')->get());
            $totalNetPosition = ($totalAssets - $totalLiabilities);
            $totalSurplus = data_get($this->application, 'loan.actual_monthly_payments') ?: 0;

            $this->responseData['finance-position'] = [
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
}
