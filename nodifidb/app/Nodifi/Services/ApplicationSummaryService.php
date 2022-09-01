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
            'Forbidden Access. You cannot run this service. You do not own nor have access to this application.'
        );

        $keyInfo = $this->getResourceSummary($this->application, [
            'submitted-to-assister-date',
            'approval-date',
            'settlement-date',
            'updated-at',
            'credit-officer-name',
            'settlement-officer-name',
        ]);

        $keyInfo = array_merge($keyInfo, ['total-commission' => $this->getTotalCommission($this->loan)]);

        $loanDetails = $this->getResourceSummary($this->loan, [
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

        $loanDetails = array_merge(['selected-lender-logo' => data_get($lender, 'logo')], $loanDetails);

        $this->responseData = [
            'key-information' => $keyInfo,
            'loan-details' => $loanDetails,
        ];

        if ($this->application->isConsumer()) {
            $totalIncome = $this->application->people()->get()->mapWithKeys(function ($item) {
                return [$item->first_name.' '.$item->last_name => $this->getTotalIncome($item->incomes()->has('kind')->get())];
            })->slice(0, 2)->toArray();

            $this->responseData['finance-position'] = [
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
