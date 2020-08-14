<?php

namespace App\JsonApi\V1\Loans;

use App\JsonApi\V1\BaseValidators;

class Validators extends BaseValidators
{
    protected $resourceType = 'loans';
    protected $rules = [
        'lead-purpose' => 'required|string|max:255',
        'lead-loan-amount' => 'required|numeric',
        'client-ideal-repayment' => 'required|numeric',
        'requested-payment-frequency' => 'required|string|max:255',
        'quoted-lender-selection' => 'nullable|string|max:100',
        'quoted-term-months' => 'nullable|integer',
        'quoted-monthly-payments' => 'nullable|numeric',
        'quoted-payment-terms' => 'nullable|string|max:50',
        'quoted-naf' => 'nullable|numeric',
        'quoted-balloon' => 'nullable|numeric',
        'quoted-base-rate' => 'nullable|integer',
        'quoted-customer-rate' => 'nullable|integer',
        'quoted-broker-commission-inc-gst' => 'nullable|numeric',
        'quoted-bank-fees' => 'nullable|numeric',
        'quoted-broker-fee' => 'nullable|numeric',
        'quoted-account-fee' => 'nullable|numeric',
        'submission-comments' => 'required|string',
        'sale-type' => 'required|string|max:255',
        'sum-purchase-price' => 'required|numeric',
    ];
}
