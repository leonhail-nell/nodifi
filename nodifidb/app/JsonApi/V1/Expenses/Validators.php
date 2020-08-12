<?php

namespace App\JsonApi\V1\Expenses;

use App\JsonApi\V1\BaseValidators;

class Validators extends BaseValidators
{
    protected $resourceType = 'expenses';
    protected $rules = [
        'lead-expense-type'            => 'required|string|max:255',
        'expense-group'                => 'required|string|max:255',
        'payment-amount'               => 'nullable|numeric',
        'payment-frequency'            => 'nullable|string|max:255',
        'financial-institution'        => 'nullable|string|max:255',
        'other-institution'            => 'nullable|string|max:255',
        'to-be-paid-out'               => 'nullable|string|max:20',
        'living-food-and-clothing'     => 'nullable|numeric',
        'living-transport'             => 'nullable|numeric',
        'living-utilities-and-rates'   => 'nullable|numeric',
        'living-lifestyle'             => 'nullable|numeric',
        'living-tv-and-communications' => 'nullable|numeric',
        'living-child-care-fees'       => 'nullable|numeric',
        'living-family-maintenance'    => 'nullable|numeric',
        'living-insurance'             => 'nullable|numeric',
        'living-education'             => 'nullable|numeric',
        'living-other-living-expenses' => 'nullable|numeric',
    ];
}
