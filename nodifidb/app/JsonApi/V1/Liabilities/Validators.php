<?php

namespace App\JsonApi\V1\Liabilities;

use App\JsonApi\V1\BaseValidators;

class Validators extends BaseValidators
{
    protected $resourceType = 'liabilities';
    protected $rules = [
        'amount-financed'       => 'nullable|numeric',
        'amount-owing'          => 'required|numeric',
        'credit-limit'          => 'nullable|numeric',
        'description-other'     => 'nullable|string|max:255',
        'end-date'              => 'nullable|date',
        'financial-institution' => 'nullable|string|max:255',
        'interest-rate'         => 'nullable|numeric',
        'liability-description' => 'required|string|max:255',
        'loan-account-number'   => 'nullable|string|max:30',
        'mortgage-structure'    => 'nullable|string|max:255',
        'other-institution'     => 'nullable|string|max:255',
        'to-be-paid-out'        => 'required|string|max:20',
    ];
}
