<?php

namespace App\Nodifi\Services;

use App\Nodifi\ApplicationInfoService;
use App\Models\Application\Lender;
use App\Models\Application\Application;

class ApplicationSummaryService extends ApplicationInfoService
{
    protected $name = 'application-summary';

    protected function setResponseData()
    {
        $keyInfo = $this->getResourceSummary($this->application, [
            'submitted-to-assister-date',
            'approval-date',
            'settlement-date',
            'updated-at',
            'credit-officer-name',
            'settlement-officer-name',
        ]);
        
        $totalCommission = $this->getTotalCommission($this->loan);

        $keyInfo = array_merge($keyInfo, ['total-commission' => number_format($totalCommission, 2, '.', '')]);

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
            $this->responseData['finance-position'] = $this->getFinancePosition();
        }
    }
}
