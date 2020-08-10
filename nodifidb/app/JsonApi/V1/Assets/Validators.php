<?php

namespace App\JsonApi\V1\Assets;

use App\JsonApi\V1\BaseValidators;

class Validators extends BaseValidators
{
    protected $resourceType = 'assets';
    protected $rules = [
        'asset_description'     => 'required|string|max:255',
        'asset_value'           => 'required|numeric',
        'bank_account_name'     => 'nullable|string|max:255',
        'bank_account_number'   => 'nullable|string|max:18',
        'bsb_number'            => 'nullable|string|max:18',
        'being_refinanced'      => 'nullable|string|max:20',
        'being_sold_traded'     => 'nullable|string|max:20',
        'covered_by_insurance'  => 'nullable|string|max:20',
        'description_other'     => 'nullable|string|max:255',
        'financial_institution' => 'nullable|string|max:255',
        'make'                  => 'nullable|string|max:255',
        'model'                 => 'nullable|string|max:100',
        'other_institution'     => 'nullable|string|max:255',
        'year_of_manufacture'   => 'nullable|integer|digits:4',
    ];
}
