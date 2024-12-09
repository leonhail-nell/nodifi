<?php

namespace App\Nodifi\Services;

use App\Nodifi\ApplicationInfoService;
use App\Nodifi\Support\SplitCalculator;
use Illuminate\Support\Str;

class ApplicationSummaryService extends ApplicationInfoService
{
    protected $name = 'application-summary';

    protected function setResponseData()
    {
        $summarise = $this->summarise($this->application, [
            'approval-condition',
            'approval-date',
            'settlement-date',
            'settlement-docs-req',
            'updated-at',
            'credit-officer-name',
            'settlement-officer-name',
            'target',
        ]);

        $totalCommission = $this->totalCommission(['actual_broker_fee', 'actual_broker_commission_inc_gst'], 'actual');

        $partnerSplit = null;

        if (filled($this->loan)) {
            $splitCalculation = SplitCalculator::fromLoan($this->loan)->toMoney();

            $partnerSplit = $splitCalculation->isZero()
                ? null
                : $splitCalculation->toDecimal();
        }

        $keyInfo = array_merge(
            $this->getSubmittedDate(),
            $summarise,
            $totalCommission,
            ['actual-partner-split' => $partnerSplit],
        );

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
            'actual-lender-reference',
            'other-lender-name',
            'actual-total-amount-financed',
        ]);

        $this->responseData = [
            'data' => [
                'key-information' => $keyInfo,
                'loan-details' => $loanDetails,
            ],
            'links' => $this->setMetaDataLinks([
                'application' => $this->application->getKey(),
                'loan' => $this->loan->getKey(),
            ]),
        ];

        if ($this->application->isConsumer()) {
            data_fill($this->responseData, 'data.finance-position', $this->getFinancePosition());
        }
    }

    private function getSubmittedDate()
    {
        $target = data_get($this->application, 'target');
        $date = data_get($this->application, 'submitted_to_'.Str::lower($target).'_date');

        return ['submitted-date' => is_null($date) ? $date : $date->format('Y-m-d')];
    }
}
