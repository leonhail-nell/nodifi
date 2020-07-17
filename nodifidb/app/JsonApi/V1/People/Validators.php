<?php

namespace App\JsonApi\V1\People;

use App\JsonApi\V1\BaseValidators;

class Validators extends BaseValidators
{
    protected $resourceType = 'people';
    protected $rules = [
        'first_name'                       => 'required|string|max:40',
        'last_name'                        => 'required|string|max:40',
        'date_of_birth'                    => 'required|date',
        'marital_status'                   => 'required|string|max:255',
        'number_of_dependants'             => 'required|integer|max:100',
        'age_of_dependants'                => 'nullable|string|max:255',
        'mobile_phone'                     => 'required|string|max:255',
        'other_phone'                      => 'nullable|string|max:255',
        'email'                            => 'required|string|max:255',
        'primary_country_of_citizenship'   => 'required|string|max:255',
        'secondary_country_of_citizenship' => 'nullable|string|max:255',
        'visa_expiry_date'                 => 'nullable|date',
        'previous_bankrupt'                => 'required|string|max:20',
        'bankruptcy_status'                => 'nullable|string|max:255',
        'bankruptcy_declared_date'         => 'nullable|date',
        'bankruptcy_discharge_date'        => 'nullable|date',
        'medicare_number'                  => 'required|string|max:20',
        'drivers_licence_number'           => 'required|string|max:20',
        'drivers_licence_state'            => 'required|string|max:255',
        'drivers_licence_card_number'      => 'nullable|string|max:255',
        'drivers_licence_expiry'           => 'nullable|date',
        'passport_number'                  => 'nullable|string|max:100',
        'passport_expiry'                  => 'nullable|date',
        'gender'                           => 'required|integer',
        'credit_status'                    => 'required|string|max:255',
    ];
}
