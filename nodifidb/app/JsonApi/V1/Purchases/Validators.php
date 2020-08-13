<?php

namespace App\JsonApi\V1\Purchases;

use App\JsonApi\V1\BaseValidators;

class Validators extends BaseValidators
{
    protected $resourceType = 'purchases';
    protected $rules = [
        'purchase-price'       => 'nullable|numeric',
        'cash-deposit'         => 'nullable|numeric',
        'trade-in-amount'      => 'nullable|numeric',
        'trade-in-description' => 'nullable|string|max:255',
        'payout-amount'        => 'nullable|numeric',
        'payout-to'            => 'nullable|string|max:10',
        'required-loan-amount' => 'nullable|numeric',
        'desription'           => 'nullable|string|max:255',
        'condition'            => 'nullable|string|max:255',
        'year-of-manufacture'  => 'nullable|integer',
        'make'                 => 'nullable|string|max:255',
        'model'                => 'nullable|string|max:255',
        'variant'              => 'nullable|string|max:128',
        'vin'                  => 'nullable|string|max:17',
        'hin'                  => 'nullable|string|max:14',
        'serial-number'        => 'nullable|string|max:50',
        'engine-number'        => 'nullable|string|max:50',
        'registration-number'  => 'nullable|string|max:20',
        'registration-state'   => 'nullable|string|max:255',
        'nvic'                 => 'nullable|string|max:20',
        'transmission'         => 'nullable|string|max:15',
        'fuel-type'            => 'nullable|string|max:100',
        'body-type'            => 'nullable|string|max:30',
        'colour'               => 'nullable|string|max:10',
        'odometer'             => 'nullable|integer',
        'hours'                => 'nullable|integer',
    ];
}
