<?php

namespace App\Nodifi\Services;

use App\Nodifi\ApplicationInfoService;

class ApplicationSummaryService extends ApplicationInfoService
{
    protected $name = 'application-summary';

    protected function setResponseData()
    {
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

        $keyInfo = array_merge($keyInfo, $this->totalCommission(['actual_broker_fee', 'actual_broker_commission_inc_gst'], 'actual'));

        $loanDetails = $this->summarise($this->loan, [
            'selected-lender-quote-algorithm-slug',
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

        $loanDetails = array_merge(['loans-id' => data_get($this->loan, 'id')], $loanDetails);

        $this->responseData = [
            'key-information' => $keyInfo,
            'loan-details' => $loanDetails,
        ];

        if ($this->application->isConsumer()) {
            $this->responseData['finance-position'] = $this->getFinancePosition();
        }
    }
}
