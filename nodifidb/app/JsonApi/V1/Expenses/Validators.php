<?php

namespace App\JsonApi\V1\Expenses;

use App\JsonApi\V1\BaseValidators;

class Validators extends BaseValidators
{
    protected $resourceType = 'expenses';
    protected $rules = [
        'lead_expense_type'            => 'required|string|max:255',
        'expense_group'                => 'required|string|max:255',
        'payment_amount'               => 'nullable|numeric',
        'payment_frequency'            => 'nullable|string|max:255',
        'financial_institution'        => 'nullable|string|max:255',
        'other_institution'            => 'nullable|string|max:255',
        'to_be_paid_out'               => 'nullable|string|max:20',
        'living_food_and_clothing'     => 'nullable|numeric',
        'living_transport'             => 'nullable|numeric',
        'living_utilities_and_rates'   => 'nullable|numeric',
        'living_lifestyle'             => 'nullable|numeric',
        'living_tv_and_communications' => 'nullable|numeric',
        'living_child_care_fees'       => 'nullable|numeric',
        'living_family_maintenance'    => 'nullable|numeric',
        'living_insurance'             => 'nullable|numeric',
        'living_education'             => 'nullable|numeric',
        'living_other_living_expenses' => 'nullable|numeric',
    ];
}
