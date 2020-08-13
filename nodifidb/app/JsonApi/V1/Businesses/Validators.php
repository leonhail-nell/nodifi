<?php

namespace App\JsonApi\V1\Businesses;

use App\JsonApi\V1\BaseValidators;

class Validators extends BaseValidators
{
    protected $resourceType = 'businesses';
    protected $rules = [
        'business-legal-name'          => 'required|string|max:255',
        'abn-number'                   => 'nullable|string|max:30',
        'acn-number'                   => 'nullable|string|max:30',
        'business-phone-number'        => 'nullable|string|max:255',
        'registered-business-name'     => 'nullable|string|max:255',
        'nature-of-business'           => 'required|string|max:80',
        'date-registered-abn'          => 'nullable|date',
        'date-registered-gst'          => 'nullable|date',
        'gst-registered'               => 'nullable|string|max:20',
        'deposit-available'            => 'nullable|string|max:20',
        'last-tax-return-available'    => 'nullable|string|max:20',
        'cash-flow-forecast-available' => 'nullable|string|max:20',
    ];
}
