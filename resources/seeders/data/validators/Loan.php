<?php

/**
 * ! NOTE: If a column/field name is updated,
 * ! CHANGE THE FIELD's VALUE HERE. or
 * ! we parse this file in the artisan command and update it there.
 */

use App\Lenders\Integrations\Pepper\Enum\RiskTier;

$resource = 'loans';

return [
    [
        'id' => '1',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            'validatable' => [
                'kinds' => ['2-2', '2-3', '2-4', '2-6'],
            ],
            'related' => [
                'relationship' => 'childParts',
                'min' => 1,
                'max' => null,
                'kinds' => ['3-10'],
            ],
        ],
    ],

    [
        'id' => '2',
        'resource' => $resource,
        'field_id' => '2-1', // 'lead_purpose',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['2-2', '2-3', '2-4', '2-5', '2-6'],
                'optional' => [],
            ],
        ],
    ],

    [
        'id' => '3',
        'resource' => $resource,
        'field_id' => '2-2', // 'lead_loan_amount',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['2-2', '2-3', '2-4', '2-5', '2-6'],
                'optional' => [],
            ],
        ],
    ],

    [
        'id' => '4',
        'resource' => $resource,
        'field_id' => '2-3', // 'client_ideal_repayment',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['2-2', '2-3', '2-4', '2-5', '2-6'],
                'optional' => [],
            ],
        ],
    ],

    [
        'id' => '5',
        'resource' => $resource,
        'field_id' => '2-4', // 'requested_payment_frequency',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['2-2', '2-3', '2-4', '2-5', '2-6'],
                'optional' => [],
            ],
        ],
    ],

    [
        'id' => '6',
        'resource' => $resource,
        'field_id' => '2-17', // 'submission_comments',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['2-2', '2-3', '2-4', '2-5', '2-6'],
                'optional' => [],
            ],
        ],
    ],

    [
        'id' => '7',
        'resource' => $resource,
        'field_id' => '2-18', // 'sale_type',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['2-2', '2-3', '2-4', '2-5', '2-6'],
                'optional' => [],
            ],
        ],
    ],

    [
        'id' => '8',
        'resource' => $resource,
        'field_id' => '2-19', // 'sum_purchase_price',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['2-2', '2-3', '2-4', '2-5', '2-6'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '9',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '2-1', // lead_purpose"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '10',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-1', // lead_purpose"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '11',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-1', // lead_purpose"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '12',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '2-2', // lead_loan_amount"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '13',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-2', // lead_loan_amount"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '14',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '2-3', // client_ideal_repayment"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '15',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-3', // client_ideal_repayment"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '16',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '2-4', // requested_payment_frequency"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '17',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-4', // requested_payment_frequency"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '18',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-4', // requested_payment_frequency"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '19',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-5', // quoted_lender_selected"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '20',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-5', // quoted_lender_selected"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:100',
        ],
    ],
    [
        'id' => '21',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-6', // quoted_term_months"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],
    ],
    [
        'id' => '22',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-7', // quoted_monthly_payments"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '23',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-8', // quoted_payment_terms"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '24',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-8', // quoted_payment_terms"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:50',
        ],
    ],
    [
        'id' => '25',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-9', // quoted_naf"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '26',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-10', // quoted_balloon"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '27',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-11', // quoted_base_rate"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '28',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-12', // quoted_customer_rate"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '29',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-13', // quoted_broker_commission_inc_gst"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '30',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-14', // quoted_bank_fees"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '31',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-15', // quoted_broker_fee"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '32',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-16', // quoted_account_fee"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '33',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '2-17', // submission_comments"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '34',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-17', // submission_comments"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '35',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '2-18', // sale_type"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '36',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-18', // sale_type"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '37',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-18', // sale_type"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '38',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'field_id' => '2-19', // sum_purchase_price"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '39',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-19', // sum_purchase_price"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '40',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'ChildKindRequired',
        'data' => [],
    ],
    [
        'id' => '41',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-1', // lead_purpose
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '42',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-2', // lead_loan_amount
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '43',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-3', // client_ideal_repayment
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '44',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-4', // requested_payment_frequency
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '45',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-5', // quoted_lender_selected
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '46',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-6', // quoted_term_months
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '47',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-7', // quoted_monthly_payments
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '48',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-8', // quoted_payment_terms
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '49',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-9', // quoted_naf
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '50',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-10', // quoted_balloon
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '51',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-11', // quoted_base_rate
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '52',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-12', // quoted_customer_rate
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '53',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-13', // quoted_broker_commission_inc_gst
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '54',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-14', // quoted_bank_fees
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '55',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-15', // quoted_broker_fee
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '56',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-16', // quoted_account_fee
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '57',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-17', // submission_comments
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '58',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-18', // sale_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '59',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-19', // sum_purchase_price
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '60',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'record',
        'validator' => 'RelatedRequired',
        'data' => [
            'related' => [
                'relationship' => 'application',
                'min' => 1,
                'max' => 1,
            ],
        ],
    ],
    [
        'id' => '61',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-1', // lead_purpose
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.lead_purposes')),
        ],
    ],
    [
        'id' => '62',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-4', // requested_payment_frequency
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.limited_frequencies')),
        ],
    ],
    [
        'id' => '63',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-18', // sale_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.sale_types')),
        ],
    ],
    [
        'id' => '64',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-1', // lead_purpose
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '65',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-4', // requested_payment_frequency
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '66',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-18', // sale_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '67',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-23', // personal_loan_reason
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.personal_loan_reasons')),
        ],
    ],
    [
        'id' => '68',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-23', // personal_loan_reason
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '69',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-23', // personal_loan_reason
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '70',
        'resource' => $resource,
        'active' => 0,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-29', // finance_for_business_purposes
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '71',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-29', // finance_for_business_purposes
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.boolean')),
        ],
    ],
    [
        'id' => '72',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-30', // loan_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '73',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-30', // loan_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.loan_types')),
        ],
    ],
    [
        'id' => '74',
        'resource' => $resource,
        'active' => 0,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-30', // loan_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '75',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-31', // lender_plenti_customer_reason
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '76',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-32', // lender_plenti_customer_reason_explanation
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '77',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-33', // lender_plenti_customer_paid_method_when_loan_due
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '78',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-31', // lender_plenti_customer_reason
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.lenders.plenti.customer_reason')),
        ],
    ],
    [
        'id' => '79',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-33', // lender_plenti_customer_paid_method_when_loan_due
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.lenders.plenti.customer_paid_method_when_loan_due')),
        ],
    ],
    [
        'id' => '80',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-31', // lender_plenti_customer_reason
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '81',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-32', // lender_plenti_customer_reason_explanation
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '82',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-33', // lender_plenti_customer_paid_method_when_loan_due
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '83',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-29', // finance_for_business_purposes
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '84',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-29', // finance_for_business_purposes
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.boolean')),
        ],
    ],
    [
        'id' => '85',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-30', // loan_type
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '86',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-34', // submit_to_lender
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    // =======================
    // Additional for MyApps2
    // =======================
    [
        'id' => '87',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-35', // selected_lender_quote_algorithm_slug
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '88',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-35', // selected_lender_quote_algorithm_slug
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '89',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-36', // requested_required_loan_amount
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '90',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-36', // requested_required_loan_amount
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '91',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-37', // requested_term_months
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],
    ],
    [
        'id' => '92',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-37', // requested_term_months
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '93',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-38', // requested_payment_terms
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '94',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-38', // requested_payment_terms
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '95',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-39', // requested_balloon
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '96',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-39', // requested_balloon
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '97',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-40', // actual_required_loan_amount
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '98',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-40', // actual_required_loan_amount
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '99',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-41', // actual_payment_frequency
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '100',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-41', // actual_payment_frequency
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '101',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-42', // actual_term_months
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],
    ],
    [
        'id' => '102',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-42', // actual_term_months
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '103',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-43', // actual_monthly_payments
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '104',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-43', // actual_monthly_payments
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '105',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-44', // actual_payment_terms
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '106',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-44', // actual_payment_terms
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '107',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-45', // actual_naf
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '108',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-45', // actual_naf
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '109',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-46', // actual_balloon
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '110',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-46', // actual_balloon
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '111',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-47', // actual_base_rate
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '112',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-47', // actual_base_rate
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '113',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-48', // actual_customer_rate
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '114',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-48', // actual_customer_rate
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '115',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-49', // actual_broker_commission_inc_gst
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '116',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-49', // actual_broker_commission_inc_gst
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '117',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-50', // actual_bank_fees
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '118',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-50', // actual_bank_fees
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '119',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-51', // actual_broker_fee
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '120',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-51', // actual_broker_fee
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '121',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-52', // actual_account_fee
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '122',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-52', // actual_account_fee
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '123',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-53', // actual_writing_rate
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '124',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-53', // actual_writing_rate
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '125',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-38', // requested_payment_terms
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.payment_terms')),
        ],
    ],
    [
        'id' => '126',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-44', // actual_payment_terms
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.payment_terms')),
        ],
    ],
    [
        'id' => '127',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-41', // actual_payment_frequency
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.limited_frequencies')),
        ],
    ],
    [
        'id' => '128',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-8', // quoted_payment_terms
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.payment_terms')),
        ],
    ],
    [
        'id' => '129',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-35', // selected_lender_quote_algorithm_slug
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'exists:lender_quote_algorithms,slug',
        ],
    ],
    [
        'id' => '130',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-54', // actual_lender_reference
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '131',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-55', // other_lender_name
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '132',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-56', // actual_partner_split
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '133',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-57', // actual_total_amount_financed
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '134',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-58', // actual_lender_quote_algorithm_slug
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '135',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-58', // actual_lender_quote_algorithm_slug
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '136',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-58', // actual_lender_quote_algorithm_slug
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'exists:lender_quote_algorithms,slug',
        ],
    ],
    [
        'id' => '137',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-59', // lender_pepper_risk_tier
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '138',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-59', // lender_pepper_risk_tier
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '139',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-59', // lender_pepper_risk_tier
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', RiskTier::toValues()),
        ],
    ],
    [
        'id' => '140',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-60', // lender_morris_business_description
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '141',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-60', // lender_morris_business_description
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '142',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-60', // lender_morris_business_description
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '143',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-61', // lender_morris_source_of_business
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '144',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-61', // lender_morris_source_of_business
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '145',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-61', // lender_morris_source_of_business
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '146',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-62', // lender_morris_loan_purpose
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '147',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-62', // lender_morris_loan_purpose
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '148',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-62', // lender_morris_loan_purpose
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '149',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-63', // lender_morris_credit_history
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '150',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-63', // lender_morris_credit_history
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '151',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-63', // lender_morris_credit_history
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '152',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-64', // actual_lender
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '153',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-64', // actual_lender
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '154',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-64', // actual_lender
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'exists:lenders,slug',
        ],
    ],
    [
        'id' => '155',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-65', // quoted_ppsr_fee
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '156',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-65', // quoted_ppsr_fee
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '157',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-65', // quoted_ppsr_fee
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'min:0',
        ],
    ],
    [
        'id' => '158',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-66', // quoted_risk_fee
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '159',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-66', // quoted_risk_fee
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '160',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-66', // quoted_risk_fee
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'min:0',
        ],
    ],
    [
        'id' => '161',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-67', // actual_ppsr_fee
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '162',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-67', // actual_ppsr_fee
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '163',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-67', // actual_ppsr_fee
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'min:0',
        ],
    ],
    [
        'id' => '164',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-68', // actual_risk_fee
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '165',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-68', // actual_risk_fee
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '166',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '2-68', // actual_risk_fee
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'min:0',
        ],
    ],
];
