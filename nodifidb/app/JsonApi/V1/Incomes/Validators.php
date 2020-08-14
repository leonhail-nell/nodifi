<?php

namespace App\JsonApi\V1\Incomes;

use App\JsonApi\V1\BaseValidators;

class Validators extends BaseValidators
{
    protected $resourceType = 'incomes';
    protected $rules = [
        'lead-employment-type'              => 'nullable|string|max:255',
        'lead-income-type'                  => 'nullable|string|max:255',
        'abn'                               => 'nullable|string|max:30',
        'additional-notes'                  => 'nullable|string',
        'benefit-amount'                    => 'nullable|numeric',
        'bonus-monthly-net'                 => 'nullable|numeric',
        'business-name'                     => 'nullable|string|max:128',
        'commission-monthly-net'            => 'nullable|numeric',
        'contact-person-direct-mobile'      => 'nullable|string|max:255',
        'depreciation'                      => 'nullable|numeric',
        'employer-name'                     => 'nullable|string|max:128',
        'employment-contact-person'         => 'nullable|string|max:128',
        'employment-job-status'             => 'nullable|string|max:255',
        'employment-on-probation'           => 'nullable|string|max:20',
        'gross-annual-income'               => 'nullable|numeric',
        'income-additional-comments'        => 'nullable|string|max:255',
        'income-period'                     => 'nullable|string|max:255',
        'investment-income'                 => 'nullable|numeric',
        'job-title'                         => 'nullable|string|max:120',
        'lead-employment-situation'         => 'nullable|string|max:255',
        'nature-of-business'                => 'nullable|string|max:128',
        'net-income'                        => 'nullable|numeric',
        'net-monthly-amount'                => 'nullable|numeric',
        'net-standard-pay'                  => 'nullable|numeric',
        'no-income-reason'                  => 'nullable|string|max:255',
        'other-benefit-description'         => 'nullable|string|max:255',
        'overtime-pay-onthly-net'           => 'nullable|numeric',
        'profit-before-tax-annual'          => 'nullable|numeric',
        'reporting-period'                  => 'nullable|string|max:255',
        'revenue'                           => 'nullable|numeric',
        'same-industry'                     => 'nullable|string|max:20',
        'self-employed-date-registered-abn' => 'nullable|date',
        'self-employed-date-registered-gst' => 'nullable|date',
        'self-employed-gst-registered'      => 'nullable|string|max:255',
        'work-allowance-net-monthly'        => 'nullable|numeric',
    ];
}
