<?php

return [
    'fields' => [
        'record-type' => [
            'type' => 'string',
            'validation' => ''
        ],
        'name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'label' => [
            'type' => 'string',
            'validation' => ''
        ],
        'created-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'addresses' => [
        'street-number' => [
            'type' => 'string',
            'validation' => ''
        ],
        'street-name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'street-type' => [
            'type' => 'string',
            'validation' => ''
        ],
        'suburb' => [
            'type' => 'string',
            'validation' => ''
        ],
        'state' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'postcode' => [
            'type' => 'string',
            'validation' => ''
        ],
        'country' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'created-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated-at' => [
            'type' => 'datetime',
            'validation' => ''
        ]
    ],
    'applications' => [
        'guid' => [
            'type' => 'string',
            'validation' => ''
        ],
        'created-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'approles' => [
        'name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'created-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'assets' => [
        'asset-description' => [
            'type' => 'string',
            'validation' => ''
        ],
        'asset-value' => [
            'type' => 'double',
            'validation' => ''
        ],
        'bank-account-name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'bank-account-number' => [
            'type' => 'string',
            'validation' => ''
        ],
        'bsb-number' => [
            'type' => 'string',
            'validation' => ''
        ],
        'being-refinanced' => [
            'type' => 'string',
            'validation' => ''
        ],
        'being-sold-traded' => [
            'type' => 'string',
            'validation' => ''
        ],
        'covered-by-insurance' => [
            'type' => 'string',
            'validation' => ''
        ],
        'description-other' => [
            'type' => 'string',
            'validation' => ''
        ],
        'financial-institution' => [
            'type' => 'string',
            'validation' => ''
        ],
        'make' => [
            'type' => 'string',
            'validation' => ''
        ],
        'model' => [
            'type' => 'string',
            'validation' => ''
        ],
        'other-institution' => [
            'type' => 'string',
            'validation' => ''
        ],
        'year-of-manufacture' => [
            'type' => 'string',
            'validation' => ''
        ],
        'created-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated-at' => [
            'type' => 'datetime',
            'validation' => ''
        ]
    ],
    'boxes' => [
        'created-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'businesses' => [
        'business-legal-name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'abn-number' => [
            'type' => 'string',
            'validation' => ''
        ],
        'acn-number' => [
            'type' => 'string',
            'validation' => ''
        ],
        'business-phone-number' => [
            'type' => 'string',
            'validation' => ''
        ],
        'registered-business-name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'nature-of-business' => [
            'type' => 'string',
            'validation' => ''
        ],
        'date-registered-abn' => [
            'type' => 'date',
            'validation' => ''
        ],
        'date-registered-gst' => [
            'type' => 'date',
            'validation' => ''
        ],
        'gst-registered' => [
            'type' => 'string',
            'validation' => ''
        ],
        'deposit-available' => [
            'type' => 'string',
            'validation' => ''
        ],
        'last-tax-return-available' => [
            'type' => 'string',
            'validation' => ''
        ],
        'cash-flow-forecast-available' => [
            'type' => 'string',
            'validation' => ''
        ],
        'created-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated-at' => [
            'type' => 'datetime',
            'validation' => ''
        ]
    ],
    'expenses' => [
        'lead-expense-type' => [
            'type' => 'string',
            'validation' => ''
        ],
        'expense-group' => [
            'type' => 'string',
            'validation' => ''
        ],
        'payment-amount' => [
            'type' => 'double',
            'validation' => ''
        ],
        'payment-frequency' => [
            'type' => 'string',
            'validation' => ''
        ],
        'financial-institution' => [
            'type' => 'string',
            'validation' => ''
        ],
        'other-institution' => [
            'type' => 'string',
            'validation' => ''
        ],
        'to-be-paid-out' => [
            'type' => 'string',
            'validation' => ''
        ],
        'living-food-and-clothing' => [
            'type' => 'double',
            'validation' => ''
        ],
        'living-transport' => [
            'type' => 'double',
            'validation' => ''
        ],
        'living-utilities-and-rates' => [
            'type' => 'double',
            'validation' => ''
        ],
        'living-lifestyle' => [
            'type' => 'double',
            'validation' => ''
        ],
        'living-tv-and-communications' => [
            'type' => 'double',
            'validation' => ''
        ],
        'living-child-care-fees' => [
            'type' => 'double',
            'validation' => ''
        ],
        'living-family-maintenance' => [
            'type' => 'double',
            'validation' => ''
        ],
        'living-insurance' => [
            'type' => 'double',
            'validation' => ''
        ],
        'living-education' => [
            'type' => 'double',
            'validation' => ''
        ],
        'living-other-living-expenses' => [
            'type' => 'double',
            'validation' => ''
        ],
        'created-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'groups' => [
        'name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'slug' => [
            'type' => 'string',
            'validation' => ''
        ],
        'created-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'incomes' => [
        'lead-employment-type' => [
            'type' => 'string',
            'validation' => ''
        ],
        'lead-income-type' => [
            'type' => 'string',
            'validation' => ''
        ],
        'abn' => [
            'type' => 'string',
            'validation' => ''
        ],
        'additional-notes' => [
            'type' => 'string',
            'validation' => ''
        ],
        'benefit-amount' => [
            'type' => 'double',
            'validation' => ''
        ],
        'bonus-monthly-net' => [
            'type' => 'double',
            'validation' => ''
        ],
        'business-name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'commission-monthly-net' => [
            'type' => 'double',
            'validation' => ''
        ],
        'contact-person-direct-mobile' => [
            'type' => 'string',
            'validation' => ''
        ],
        'depreciation' => [
            'type' => 'double',
            'validation' => ''
        ],
        'employer-name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'employment-contact-person' => [
            'type' => 'string',
            'validation' => ''
        ],
        'employment-job-status' => [
            'type' => 'string',
            'validation' => ''
        ],
        'employment-on-probation' => [
            'type' => 'string',
            'validation' => ''
        ],
        'end-date' => [
            'type' => 'date',
            'validation' => ''
        ],
        'gross-annual-income' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'income-additional-comments' => [
            'type' => 'string',
            'validation' => ''
        ],
        'income-period' => [
            'type' => 'string',
            'validation' => ''
        ],
        'income-situation' => [
            'type' => 'string',
            'validation' => ''
        ],
        'investment-income' => [
            'type' => 'double',
            'validation' => ''
        ],
        'job-title' => [
            'type' => 'string',
            'validation' => ''
        ],
        'lead-employment-situation' => [
            'type' => 'string',
            'validation' => ''
        ],
        'nature-of-business' => [
            'type' => 'string',
            'validation' => ''
        ],
        'net-income' => [
            'type' => 'double',
            'validation' => ''
        ],
        'net-monthly-amount' => [
            'type' => 'double',
            'validation' => ''
        ],
        'net-standard-pay' => [
            'type' => 'double',
            'validation' => ''
        ],
        'no-income-reason' => [
            'type' => 'string',
            'validation' => ''
        ],
        'other-benefit-description' => [
            'type' => 'string',
            'validation' => ''
        ],
        'overtime-pay-monthly-net' => [
            'type' => 'double',
            'validation' => ''
        ],
        'profit-before-tax-annual' => [
            'type' => 'double',
            'validation' => ''
        ],
        'reporting-period' => [
            'type' => 'string',
            'validation' => ''
        ],
        'revenue' => [
            'type' => 'double',
            'validation' => ''
        ],
        'same-industry' => [
            'type' => 'string',
            'validation' => ''
        ],
        'self-employed-date-registered-abn' => [
            'type' => 'date',
            'validation' => ''
        ],
        'self-employed-date-registered-gst' => [
            'type' => 'date',
            'validation' => ''
        ],
        'self-employed-gst-registered' => [
            'type' => 'string',
            'validation' => ''
        ],
        'estimated-term-in-months' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'estimated-gap-before-in-weeks' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'start-date' => [
            'type' => 'date',
            'validation' => ''
        ],
        'work-allowance-net-monthly' => [
            'type' => 'double',
            'validation' => ''
        ],
        'created-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'liabilities' => [
        'amount-financed' => [
            'type' => 'double',
            'validation' => ''
        ],
        'amount-owing' => [
            'type' => 'double',
            'validation' => ''
        ],
        'credit-limit' => [
            'type' => 'double',
            'validation' => ''
        ],
        'description-other' => [
            'type' => 'string',
            'validation' => ''
        ],
        'end-date' => [
            'type' => 'date',
            'validation' => ''
        ],
        'financial-institution' => [
            'type' => 'string',
            'validation' => ''
        ],
        'interest-rate' => [
            'type' => 'double',
            'validation' => ''
        ],
        'liability-description' => [
            'type' => 'string',
            'validation' => ''
        ],
        'loan-account-number' => [
            'type' => 'string',
            'validation' => ''
        ],
        'mortgage-structure' => [
            'type' => 'string',
            'validation' => ''
        ],
        'other-institution' => [
            'type' => 'string',
            'validation' => ''
        ],
        'to-be-paid-out' => [
            'type' => 'string',
            'validation' => ''
        ],
        'created-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'loans' => [
        'lead-purpose' => [
            'type' => 'string',
            'validation' => ''
        ],
        'lead-loan-amount' => [
            'type' => 'double',
            'validation' => ''
        ],
        'client-ideal-repayment' => [
            'type' => 'double',
            'validation' => ''
        ],
        'requested-payment-frequency' => [
            'type' => 'string',
            'validation' => ''
        ],
        'quoted-lender-selection' => [
            'type' => 'string',
            'validation' => ''
        ],
        'quoted-term-months' => [
            'type' => 'string',
            'validation' => ''
        ],
        'quoted-monthly-payments' => [
            'type' => 'double',
            'validation' => ''
        ],
        'quoted-payment-terms' => [
            'type' => 'string',
            'validation' => ''
        ],
        'quoted-naf' => [
            'type' => 'double',
            'validation' => ''
        ],
        'quoted-balloon' => [
            'type' => 'double',
            'validation' => ''
        ],
        'quoted-base-rate' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'quoted-customer-rate' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'quoted-broker-commission-inc-gst' => [
            'type' => 'double',
            'validation' => ''
        ],
        'quoted-bank-fees' => [
            'type' => 'double',
            'validation' => ''
        ],
        'quoted-broker-fee' => [
            'type' => 'double',
            'validation' => ''
        ],
        'quoted-account-fee' => [
            'type' => 'double',
            'validation' => ''
        ],
        'submission-comments' => [
            'type' => 'string',
            'validation' => ''
        ],
        'sale-type' => [
            'type' => 'string',
            'validation' => ''
        ],
        'sum-purchase-price' => [
            'type' => 'double',
            'validation' => ''
        ],
        'created-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'locations' => [
        'name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'postcode' => [
            'type' => 'string',
            'validation' => ''
        ],
        'locality' => [
            'type' => 'string',
            'validation' => ''
        ],
        'state-abr' => [
            'type' => 'string',
            'validation' => ''
        ],
        'country' => [
            'type' => 'string',
            'validation' => ''
        ],
        'created-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'occupancies' => [
        'start-date' => [
            'type' => 'date',
            'validation' => ''
        ],
        'end-date' => [
            'type' => 'date',
            'validation' => ''
        ],
        'residential-situation' => [
            'type' => 'string',
            'validation' => ''
        ],
        'occupancy-situation' => [
            'type' => 'string',
            'validation' => ''
        ],
        'estimated-term-in-months' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'created-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'parts' => [
        'priority' => [
            'type' => 'integer',
            'validation' => '',
        ],
    ],
    'people' => [
        'first-name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'last-name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'date-of-birth' => [
            'type' => 'date',
            'validation' => ''
        ],
        'marital-status' => [
            'type' => 'string',
            'validation' => ''
        ],
        'number-of-dependants' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'age-of-dependants' => [
            'type' => 'string',
            'validation' => ''
        ],
        'mobile-phone' => [
            'type' => 'string',
            'validation' => ''
        ],
        'other-phone' => [
            'type' => 'string',
            'validation' => ''
        ],
        'email' => [
            'type' => 'string',
            'validation' => ''
        ],
        'primary-country-of-citizenship' => [
            'type' => 'string',
            'validation' => ''
        ],
        'secondary-country-of-citizenship' => [
            'type' => 'string',
            'validation' => ''
        ],
        'visa-expiry-date' => [
            'type' => 'date',
            'validation' => ''
        ],
        'previous-bankrupt' => [
            'type' => 'string',
            'validation' => ''
        ],
        'bankruptcy-status' => [
            'type' => 'string',
            'validation' => ''
        ],
        'bankruptcy-declared-date' => [
            'type' => 'date',
            'validation' => ''
        ],
        'bankruptcy-discharge-date' => [
            'type' => 'date',
            'validation' => ''
        ],
        'medicare-number' => [
            'type' => 'string',
            'validation' => ''
        ],
        'drivers-licence-number' => [
            'type' => 'string',
            'validation' => ''
        ],
        'drivers-licence-state' => [
            'type' => 'string',
            'validation' => ''
        ],
        'drivers-licence-card-number' => [
            'type' => 'string',
            'validation' => ''
        ],
        'drivers-licence-expiry' => [
            'type' => 'date',
            'validation' => ''
        ],
        'passport-number' => [
            'type' => 'string',
            'validation' => ''
        ],
        'passport-expiry' => [
            'type' => 'date',
            'validation' => ''
        ],
        'gender' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'credit-status' => [
            'type' => 'string',
            'validation' => ''
        ],
        'created-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'purchases' => [
        'purchase-price' => [
            'type' => 'double',
            'validation' => ''
        ],
        'cash-deposit' => [
            'type' => 'double',
            'validation' => ''
        ],
        'trade-in-amount' => [
            'type' => 'double',
            'validation' => ''
        ],
        'trade-in-description' => [
            'type' => 'string',
            'validation' => ''
        ],
        'payout-amount' => [
            'type' => 'double',
            'validation' => ''
        ],
        'payout-to' => [
            'type' => 'string',
            'validation' => ''
        ],
        'required-loan-amount' => [
            'type' => 'double',
            'validation' => ''
        ],
        'description' => [
            'type' => 'string',
            'validation' => ''
        ],
        'condition' => [
            'type' => 'string',
            'validation' => ''
        ],
        'year-of-manufacture' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'make' => [
            'type' => 'string',
            'validation' => ''
        ],
        'model' => [
            'type' => 'string',
            'validation' => ''
        ],
        'variant' => [
            'type' => 'string',
            'validation' => ''
        ],
        'vin' => [
            'type' => 'string',
            'validation' => ''
        ],
        'hin' => [
            'type' => 'string',
            'validation' => ''
        ],
        'serial-number' => [
            'type' => 'string',
            'validation' => ''
        ],
        'engine-number' => [
            'type' => 'string',
            'validation' => ''
        ],
        'registration-number' => [
            'type' => 'string',
            'validation' => ''
        ],
        'registration-state' => [
            'type' => 'string',
            'validation' => ''
        ],
        'nvic' => [
            'type' => 'string',
            'validation' => ''
        ],
        'transmission' => [
            'type' => 'string',
            'validation' => ''
        ],
        'fuel-type' => [
            'type' => 'string',
            'validation' => ''
        ],
        'body-type' => [
            'type' => 'string',
            'validation' => ''
        ],
        'colour' => [
            'type' => 'string',
            'validation' => ''
        ],
        'odometer' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'hours' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'created-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated-at' => [
            'type' => 'datetime',
            'validation' => ''
        ]
    ],
    'references' => [
        'business-name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'email' => [
            'type' => 'string',
            'validation' => ''
        ],
        'is-business' => [
            'type' => 'string',
            'validation' => ''
        ],
        'business-name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'phone' => [
            'type' => 'string',
            'validation' => ''
        ],
        'date' => [
            'type' => 'date',
            'validation' => ''
        ],
        'relationship' => [
            'type' => 'string',
            'validation' => ''
        ],
        'created-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],

        'updated-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'roles' => [
        'name' => [
            'type' => 'string',
            'validation' => '',
        ]
    ],
    'kinds' => [
        'name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'record-type' => [
            'type' => 'string',
            'validation' => ''
        ],
        'deactivated-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'created-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'users' => [
        'username' => [
            'type' => 'string',
            'validation' => '',
        ],
        'password' => [
            'type' => 'string',
            'validation' => '',
        ],
        'email' => [
            'type' => 'string',
            'validation' => '',
        ],
        'email-verified-at' => [
            'type' => 'datetime',
            'validation' => '',
        ],
        'remember-token' => [
            'type' => 'string',
            'validation' => '',
        ],
        'created-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'validations' => [
        'validatable-type' => [
            'type' => 'string',
            'validation' => '',
        ],
        'rule-name' => [
            'type' => 'string',
            'validation' => '',
        ],
        'rule-resource' => [
            'type' => 'string',
            'validation' => '',
        ],
        'rule-level' => [
            'type' => 'string',
            'validation' => '',
        ],
        'passed' => [
            'type' => 'boolean',
            'validation' => '',
        ],
        'message' => [
            'type' => 'string',
            'validation' => '',
        ],
        'created-at' => [
            'type' => 'datetime',
            'validation' => '',
        ],
        'updated-at' => [
            'type' => 'datetime',
            'validation' => '',
        ],
    ],
    'validation-rules' => [
        'resource' => [
            'type' => 'string',
            'validation' => '',
        ],
        'strict' => [
            'type' => 'boolean',
            'validation' => '',
        ],
        'level' => [
            'type' => 'string',
            'validation' => '',
        ],
        'name' => [
            'type' => 'string',
            'validation' => '',
        ],
        'value' => [
            'type' => 'string',
            'validation' => '',
        ],
        'validator' => [
            'type' => 'string',
            'validation' => '',
        ],
        'data' => [
            'type' => 'string',
            'validation' => '',
        ],
        'created-at' => [
            'type' => 'datetime',
            'validation' => '',
        ],
        'updated-at' => [
            'type' => 'datetime',
            'validation' => '',
        ],
    ],
    'visas' => [
        'name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'subclass' => [
            'type' => 'string',
            'validation' => ''
        ],
        'home-affairs-url' => [
            'type' => 'string',
            'validation' => ''
        ],
    ],

     // FLEX ----------------------------------------------------------------------------------------------------------------------
     'blocks' => [
        'order' => [
            'type' => 'integer',
            'validation' => '',
        ],
        'created-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'components' => [
        'name' => [
            'type' => 'sring',
            'validation' => '',
        ],
        'created-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'flows' => [
        'slug' => [
            'type' => 'string',
            'validation' => '',
        ],
        'description' => [
            'type' => 'string',
            'validation' => '',
        ],
        'controller' => [
            'type' => 'string',
            'validation' => '',
        ],
        'config' => [
            'type' => 'json',
            'validation' => '',
        ],
        'created-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'flow-statuses' => [
        'current-step' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'created-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'layouts' => [
        'name' => [
            'type' => 'sring',
            'validation' => '',
        ],
        'created-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'settings' => [
        'name' => [
            'type' => 'string',
            'validation' => '',
        ],
        'value' => [
            'type' => 'string',
            'validation' => '',
        ],
        'context' => [
            'type' => 'string',
            'validation' => '',
        ],
        'created-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'spaces' => [
        'name' => [
            'type' => 'sring',
            'validation' => '',
        ],
        'created-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'steps' => [
        'index' => [
            'type' => 'integer',
            'validation' => ''
        ],
        'name' => [
            'type' => 'string',
            'validation' => ''
        ],
        'created-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'step-statuses' => [
        'value' => [
            'type' => 'string',
            'validation' => ''
        ],
        'created-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
    'subscriptions' => [
        'name' => [
            'type' => 'sring',
            'validation' => '',
        ],
        'created-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
        'updated-at' => [
            'type' => 'datetime',
            'validation' => ''
        ],
    ],
];
