<?php

namespace App\JsonApi\V1\Assets;

use App\JsonApi\V1\BaseValidators;

class Validators extends BaseValidators
{
    protected $resourceType = 'assets';
    protected $rules = [
        'asset-description'     => 'required|string|max:255',
        'asset-value'           => 'required|numeric',
        'bank-account-name'     => 'nullable|string|max:255',
        'bank-account-number'   => 'nullable|string|max:18',
        'bsb-number'            => 'nullable|string|max:18',
        'being-refinanced'      => 'nullable|string|max:20',
        'being-sold-traded'     => 'nullable|string|max:20',
        'covered-by-insurance'  => 'nullable|string|max:20',
        'description-other'     => 'nullable|string|max:255',
        'financial-institution' => 'nullable|string|max:255',
        'make'                  => 'nullable|string|max:255',
        'model'                 => 'nullable|string|max:100',
        'other-institution'     => 'nullable|string|max:255',
        'year-of-manufacture'   => 'nullable|integer|digits:4',
    ];
}
