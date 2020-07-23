<?php

namespace App\JsonApi\V1\Liabilities;

use App\JsonApi\V1\BaseValidators;

class Validators extends BaseValidators
{
    protected $resourceType = 'liabilities';
    protected $rules = [
        'amount_financed'       => 'nullable|numeric',
        'amount_owing'          => 'required|numeric',
        'credit_limit'          => 'nullable|numeric',
        'description_other'     => 'nullable|string|max:255',
        'end_date'              => 'nullable|date',
        'financial_institution' => 'nullable|string|max:255',
        'interest_rate'         => 'nullable|numeric',
        'liability_description' => 'required|string|max:255',
        'loan_account_number'   => 'nullable|string|max:30',
        'mortgage_structure'    => 'nullable|string|max:255',
        'other_institution'     => 'nullable|string|max:255',
        'to_be_paid_out'        => 'required|string|max:20',
    ];
}
