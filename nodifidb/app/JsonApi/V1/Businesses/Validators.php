<?php

namespace App\JsonApi\V1\Businesses;

use App\JsonApi\V1\BaseValidators;

class Validators extends BaseValidators
{
    protected $resourceType = 'businesses';
    protected $rules = [
        'business_legal_name'          => 'required|string|max:255',
        'abn_number'                   => 'nullable|string|max:30',
        'acn_number'                   => 'nullable|string|max:30',
        'business_phone_number'        => 'nullable|string|max:255',
        'registered_business_name'     => 'nullable|string|max:255',
        'nature_of_business'           => 'required|string|max:80',
        'date_registered_abn'          => 'nullable|date',
        'date_registered_gst'          => 'nullable|date',
        'gst_registered'               => 'nullable|string|max:20',
        'deposit_available'            => 'nullable|string|max:20',
        'last_tax_return_available'    => 'nullable|string|max:20',
        'cash_flow_forecast_available' => 'nullable|string|max:20',
    ];
}
