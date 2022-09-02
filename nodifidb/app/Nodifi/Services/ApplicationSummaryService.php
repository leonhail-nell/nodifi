<?php

namespace App\Nodifi\Services;

use App\Nodifi\ApplicationInfoService;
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
        
        $keyInfo = array_merge($keyInfo, $this->totalCommission());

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

        $loanDetails = array_merge($this->selectedLenderLogo(), $loanDetails);

        $this->responseData = [
            'key-information' => $keyInfo,
            'loan-details' => $loanDetails,
        ];

        if ($this->application->isConsumer()) {
            $this->responseData['finance-position'] = $this->getFinancePosition();
        }
    }
>>>>>>> bac7d371d2fe6e482c50cbe14fde7ff21757d5b8
}
