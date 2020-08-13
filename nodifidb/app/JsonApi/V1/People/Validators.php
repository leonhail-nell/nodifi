<?php

namespace App\JsonApi\V1\People;

use App\JsonApi\V1\BaseValidators;

class Validators extends BaseValidators
{
    protected $resourceType = 'people';
    protected $rules = [
        'first-name'                       => 'required|string|max:40',
        'last-name'                        => 'required|string|max:40',
        'date-of-birth'                    => 'required|date',
        'marital-status'                   => 'required|string|max:255',
        'number-of-dependants'             => 'required|integer|max:100',
        'age-of-dependants'                => 'nullable|string|max:255',
        'mobile-phone'                     => 'required|string|max:255',
        'other-phone'                      => 'nullable|string|max:255',
        'email'                            => 'required|string|max:255',
        'primary-country-of-citizenship'   => 'required|string|max:255',
        'secondary-country-of-citizenship' => 'nullable|string|max:255',
        'visa-expiry-date'                 => 'nullable|date',
        'previous-bankrupt'                => 'required|string|max:20',
        'bankruptcy-status'                => 'nullable|string|max:255',
        'bankruptcy-declared-date'         => 'nullable|date',
        'bankruptcy-discharge-date'        => 'nullable|date',
        'medicare-number'                  => 'required|string|max:20',
        'drivers-licence-number'           => 'required|string|max:20',
        'drivers-licence-state'            => 'required|string|max:255',
        'drivers-licence-card-number'      => 'nullable|string|max:255',
        'drivers-licence-expiry'           => 'nullable|date',
        'passport-number'                  => 'nullable|string|max:100',
        'passport-expiry'                  => 'nullable|date',
        'gender'                           => 'required|integer',
        'credit-status'                    => 'required|string|max:255',
    ];
}
