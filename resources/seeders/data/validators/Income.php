<?php

use App\Rules\Abn;

/**
 * ! NOTE: If a column/field name is updated,
 * ! CHANGE THE FIELD's VALUE HERE. or
 * ! we parse this file in the artisan command and update it there.
 */
$resource = 'incomes';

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
                'kinds' => ['12-21'],
            ],
            'related' => [
                'relationship' => 'assets',
                'min' => 1,
                'max' => 1,
                'kinds' => ['10-14'],
            ],
        ],
    ],
    [
        'id' => '2',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            'validatable' => [
                'kinds' => ['12-21'],
            ],
            'related' => [
                'relationship' => 'assets',
                'min' => 1,
                'max' => 1,
                'kinds' => ['10-14'],
            ],
        ],
    ],
    [
        'id' => '3',
        'resource' => $resource,
        'field_id' => '12-1', // 'abn',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['12-29'],
                'optional' => ['12-28'],
            ],
        ],
    ],
    [
        'id' => '4',
        'resource' => $resource,
        'field_id' => '12-2', // 'additional_notes',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['12-23', '12-25', '12-26', '12-27'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '5',
        'resource' => $resource,
        'field_id' => '12-3', // 'benefit_amount',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [
                    '12-3', '12-4',  '12-5',  '12-6',  '12-7',  '12-8',
                    '12-9', '12-10', '12-11', '12-12', '12-13', '12-14',
                ],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '6',
        'resource' => $resource,
        'field_id' => '12-4', // 'bonus_monthly_net',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'IfThenElseCondition',
        'data' => [
            'if' => [
                'function' => 'and',
                'conditions' => [
                    [
                        'field' => 'kind.id',
                        'value' => ['12-28'],
                        'operator' => 'eq',
                    ],
                    [
                        'field' => 'bonus_monthly_net',
                        'value' => 'null',
                        'operator' => 'neq',
                    ],
                ],
            ],
            'else' => [
                'field' => 'bonus_monthly_net',
                'value' => '',
                'operator' => 'empty',
            ],
            'then' => [
                'field' => 'bonus_monthly_net',
                'value' => '',
                'operator' => 'required',
            ],
            'error' => "Income of this kind require the \'bonus_monthly_net\' field to be populated if \'bonus_monthly_net \' is set to null. Otherwise, \'bonus_monthly_net\' must be left blank.",
        ],
    ],
    [
        'id' => '7',
        'resource' => $resource,
        'field_id' => '12-5', // 'business_name',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [
                    '12-16', '12-29',
                ],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '8',
        'resource' => $resource,
        'field_id' => '12-6', // 'commission_monthly_net',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'IfThenElseCondition',
        'data' => [
            'if' => [
                'function' => 'and',
                'conditions' => [
                    [
                        'field' => 'kind.id',
                        'value' => ['12-28'],
                        'operator' => 'eq',
                    ],
                    [
                        'field' => 'commission_monthly_net',
                        'value' => 'null',
                        'operator' => 'neq',
                    ],
                ],
            ],
            'else' => [
                'field' => 'commission_monthly_net',
                'value' => '',
                'operator' => 'empty',
            ],
            'then' => [
                'field' => 'commission_monthly_net',
                'value' => '',
                'operator' => 'required',
            ],
            'error' => "Income of this kind require the \'commission_monthly_net\' field to be populated if \'commission_monthly_net \' is set to null. Otherwise, \'commission_monthly_net\' must be left blank.",
        ],
    ],
    [
        'id' => '9',
        'resource' => $resource,
        'field_id' => '12-7', // 'contact_person_direct_mobile',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['12-28'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '10',
        'resource' => $resource,
        'field_id' => '12-9', // 'employer_name',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['12-28'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '11',
        'resource' => $resource,
        'field_id' => '12-10', // 'employment_contact_person',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['12-28'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '12',
        'resource' => $resource,
        'field_id' => '12-11', // 'employment_job_status',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['12-28', '12-29'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '13',
        'resource' => $resource,
        'field_id' => '12-12', // 'employment_on_probation',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['12-28'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '14',
        'resource' => $resource,
        'field_id' => '12-16', // 'income_period',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [
                    '12-3',  '12-4',  '12-5',  '12-6',  '12-7',  '12-8',  '12-9',
                    '12-10', '12-11', '12-12', '12-13', '12-14', '12-18', '12-19',
                    '12-20', '12-21', '12-22', '12-25', '12-26', '12-27', '12-28',
                ],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '15',
        'resource' => $resource,
        'field_id' => '12-19', // 'investment_income',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['12-18', '12-19', '12-20', '12-21', '12-22'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '16',
        'resource' => $resource,
        'field_id' => '12-20', // 'job_title',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['12-28'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '17',
        'resource' => $resource,
        'field_id' => '12-21', // 'nature_of_business',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['12-29'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '18',
        'resource' => $resource,
        'field_id' => '12-22', // 'net_income',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['12-25', '12-26', '12-27', '12-28'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '19',
        'resource' => $resource,
        'field_id' => '12-24', // 'net_standard_pay',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['12-28'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '20',
        'resource' => $resource,
        'field_id' => '12-25', // 'no_income_reason',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['12-23'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '21',
        'resource' => $resource,
        'field_id' => '12-26', // 'other_benefit_description',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['12-11'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '22',
        'resource' => $resource,
        'field_id' => '12-29', // 'reporting_period',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['12-29'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '23',
        'resource' => $resource,
        'field_id' => '12-32', // 'self_employed_date_registered_abn',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['12-29'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '24',
        'resource' => $resource,
        'field_id' => '12-33', // 'self_employed_date_registered_gst',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'IfThenElseCondition',
        'data' => [
            'if' => [
                'function' => 'and',
                'conditions' => [
                    [
                        'field' => 'kind.id',
                        'value' => ['12-29'],
                        'operator' => 'eq',
                    ],
                    [
                        'field' => 'self_employed_gst_registered',
                        'value' => '1',
                        'operator' => 'eq',
                    ],
                ],
            ],
            'else' => [
                'field' => 'self_employed_date_registered_gst',
                'value' => '',
                'operator' => 'empty',
            ],
            'then' => [
                'field' => 'self_employed_date_registered_gst',
                'value' => '',
                'operator' => 'required',
            ],
            'error' => "Income of this kind require the \'self_employed_date_registered_gst\' field to be populated if \'self_employed_gst_registered \' is set to TRUE. Otherwise, \'self_employed_date_registered_gst\' must be left blank.",
        ],
    ],
    [
        'id' => '25',
        'resource' => $resource,
        'field_id' => '12-34', // 'self_employed_gst_registered',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => ['12-29'],
                'optional' => [],
            ],
        ],
    ],
    [
        'id' => '26',
        'resource' => $resource,
        'field_id' => '12-27', // 'overtime_pay_monthly_net',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'IfThenElseCondition',
        'data' => [
            'if' => [
                'function' => 'and',
                'conditions' => [
                    [
                        'field' => 'kind.id',
                        'value' => ['12-28'],
                        'operator' => 'eq',
                    ],
                    [
                        'field' => 'overtime_pay_monthly_net',
                        'value' => 'null',
                        'operator' => 'neq',
                    ],
                ],
            ],
            'else' => [
                'field' => 'overtime_pay_monthly_net',
                'value' => '',
                'operator' => 'empty',
            ],
            'then' => [
                'field' => 'overtime_pay_monthly_net',
                'value' => '',
                'operator' => 'required',
            ],
            'error' => "Income of this kind require the \'overtime_pay_monthly_net\' field to be populated if \'overtime_pay_monthly_net \' is set to null. Otherwise, \'overtime_pay_monthly_net\' must be left blank.",
        ],
    ],
    [
        'id' => '27',
        'resource' => $resource,
        'field_id' => '12-38', // 'work_allowance_net_monthly',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'IfThenElseCondition',
        'data' => [
            'if' => [
                'function' => 'and',
                'conditions' => [
                    [
                        'field' => 'kind.id',
                        'value' => ['12-28'],
                        'operator' => 'eq',
                    ],
                    [
                        'field' => 'work_allowance_net_monthly',
                        'value' => 'null',
                        'operator' => 'neq',
                    ],
                ],
            ],
            'else' => [
                'field' => 'work_allowance_net_monthly',
                'value' => '',
                'operator' => 'empty',
            ],
            'then' => [
                'field' => 'work_allowance_net_monthly',
                'value' => '',
                'operator' => 'required',
            ],
            'error' => "Income of this kind require the \'work_allowance_net_monthly\' field to be populated if \'work_allowance_net_monthly \' is set to null. Otherwise, \'work_allowance_net_monthly\' must be left blank.",
        ],
    ],
    [
        'id' => '28',
        'resource' => $resource,
        'field_id' => '12-8', // 'depreciation',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'IfThenElseCondition',
        'data' => [
            'if' => [
                'function' => 'and',
                'conditions' => [
                    [
                        'field' => 'kind.id',
                        'value' => ['12-29'],
                        'operator' => 'eq',
                    ],
                    [
                        'field' => 'application.loan.kind.id',
                        'value' => ['2-2', '2-3', '2-4', '2-6'],
                        'operator' => 'eq',
                    ],
                ],
            ],
            'else' => [
                'field' => 'depreciation',
                'value' => '',
                'operator' => 'empty',
            ],
            'then' => [
                'field' => 'depreciation',
                'value' => '0',
                'operator' => 'gt',
            ],
            'error' => "Income of this kind require the \'depreciation\' field to be populated if \'loan type \' is set to Commercial. Otherwise, \'depreciation\' must be left blank.",
        ],
    ],
    [
        'id' => '29',
        'resource' => $resource,
        'field_id' => '12-14', // 'gross_annual_income',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'IfThenElseCondition',
        'data' => [
            'if' => [
                'function' => 'and',
                'conditions' => [
                    [
                        'field' => 'kind.id',
                        'value' => ['12-29'],
                        'operator' => 'eq',
                    ],
                    [
                        'field' => 'application.loan.kind.id',
                        'value' => ['2-5'],
                        'operator' => 'eq',
                    ],
                ],
            ],
            'else' => [
                'field' => 'gross_annual_income',
                'value' => '',
                'operator' => 'empty',
            ],
            'then' => [
                'field' => 'gross_annual_income',
                'value' => '0',
                'operator' => 'gt',
            ],
            'error' => "Income of this kind require the \'gross_annual_income\' field to be populated if \'loan type \' is set to Consumer. Otherwise, \'gross_annual_income\' must be left blank.",
        ],
    ],
    [
        'id' => '30',
        'resource' => $resource,
        'field_id' => '12-23', // 'net_monthly_amount',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'IfThenElseCondition',
        'data' => [
            'if' => [
                'function' => 'and',
                'conditions' => [
                    [
                        'field' => 'kind.id',
                        'value' => ['12-29'],
                        'operator' => 'eq',
                    ],
                    [
                        'field' => 'application.loan.kind.id',
                        'value' => ['2-5'],
                        'operator' => 'eq',
                    ],
                ],
            ],
            'else' => [
                'field' => 'net_monthly_amount',
                'value' => '',
                'operator' => 'empty',
            ],
            'then' => [
                'field' => 'net_monthly_amount',
                'value' => '0',
                'operator' => 'gt',
            ],
            'error' => "Income of this kind require the \'net_monthly_amount\' field to be populated if \'loan type \' is set to Consumer. Otherwise, \'net_monthly_amount\' must be left blank.",
        ],
    ],
    [
        'id' => '31',
        'resource' => $resource,
        'field_id' => '12-28', // 'profit_before_tax_annual',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'IfThenElseCondition',
        'data' => [
            'if' => [
                'function' => 'and',
                'conditions' => [
                    [
                        'field' => 'kind.id',
                        'value' => ['12-29'],
                        'operator' => 'eq',
                    ],
                    [
                        'field' => 'application.loan.kind.id',
                        'value' => ['2-2', '2-3', '2-4', '2-6'],
                        'operator' => 'eq',
                    ],
                ],
            ],
            'else' => [
                'field' => 'profit_before_tax_annual',
                'value' => '',
                'operator' => 'empty',
            ],
            'then' => [
                'field' => 'profit_before_tax_annual',
                'value' => '0',
                'operator' => 'gt',
            ],
            'error' => "Income of this kind require the \'profit_before_tax_annual\' field to be populated if \'loan type \' is set to Commercial. Otherwise, \'profit_before_tax_annual\' must be left blank.",
        ],
    ],
    [
        'id' => '32',
        'resource' => $resource,
        'field_id' => '12-30', // 'revenue',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'IfThenElseCondition',
        'data' => [
            'if' => [
                'function' => 'and',
                'conditions' => [
                    [
                        'field' => 'kind.id',
                        'value' => ['12-29'],
                        'operator' => 'eq',
                    ],
                    [
                        'field' => 'application.loan.kind.id',
                        'value' => ['2-2', '2-3', '2-4', '2-6'],
                        'operator' => 'eq',
                    ],
                ],
            ],
            'else' => [
                'field' => 'revenue',
                'value' => '',
                'operator' => 'empty',
            ],
            'then' => [
                'field' => 'revenue',
                'value' => '0',
                'operator' => 'gt',
            ],
            'error' => "Income of this kind require the \'revenue\' field to be populated if \'loan type \' is set to Commercial. Otherwise, \'revenue\' must be left blank.",
        ],
    ],
    [
        'id' => '33',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-1', // abn"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '34',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-1', // abn"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:30',
        ],
    ],
    [
        'id' => '35',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-2', // additional_notes"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '36',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-3', // benefit_amount"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '37',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-4', // bonus_monthly_net"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '38',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-5', // business_name"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '39',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-5', // business_name"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:128',
        ],
    ],
    [
        'id' => '40',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-6', // commission_monthly_net"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '41',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-7', // contact_person_direct_mobile"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '42',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-7', // contact_person_direct_mobile"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '43',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-8', // depreciation"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '44',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-9', // employer_name"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '45',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-9', // employer_name"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:128',
        ],
    ],
    [
        'id' => '46',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-10', // employment_contact_person"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '47',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-10', // employment_contact_person"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:128',
        ],
    ],
    [
        'id' => '48',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-11', // employment_job_status"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '49',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-11', // employment_job_status"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '50',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-12', // employment_on_probation"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '51',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-12', // employment_on_probation"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:20',
        ],
    ],
    [
        'id' => '52',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-14', // gross_annual_income"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '53',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-15', // income_additional_comments"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '54',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-15', // income_additional_comments"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '55',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-16', // income_period"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '56',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-16', // income_period"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '57',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-19', // investment_income"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '58',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-20', // job_title"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '59',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-20', // job_title"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:120',
        ],
    ],
    [
        'id' => '60',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-21', // nature_of_business"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '61',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-21', // nature_of_business"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:128',
        ],
    ],
    [
        'id' => '62',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-22', // net_income"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '63',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-23', // net_monthly_amount"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '64',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-24', // net_standard_pay"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '65',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-25', // no_income_reason"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '66',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-25', // no_income_reason"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '67',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-26', // other_benefit_description"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '68',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-26', // other_benefit_description"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '69',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-27', // overtime_pay_monthly_net"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '70',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-28', // profit_before_tax_annual"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '71',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-29', // reporting_period"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '72',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-29', // reporting_period"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '73',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-30', // revenue"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '74',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-31', // same_industry"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '75',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-31', // same_industry"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:20',
        ],
    ],
    [
        'id' => '76',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-32', // self_employed_date_registered_abn"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date',
        ],
    ],
    [
        'id' => '77',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-33', // self_employed_date_registered_gst"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date',
        ],
    ],
    [
        'id' => '78',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-34', // self_employed_gst_registered"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '79',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-34', // self_employed_gst_registered"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'max:255',
        ],
    ],
    [
        'id' => '80',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-38', // work_allowance_net_monthly"
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '81',
        'resource' => $resource,
        'active' => 1,
        'strict' => '0',
        'level' => 'record',
        'validator' => 'ChildKindRequired',
        'data' => [],
    ],
    [
        'id' => '82',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-1', // abn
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
        'field_id' => '12-2', // additional_notes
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
        'field_id' => '12-3', // benefit_amount
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '85',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-4', // bonus_monthly_net
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '86',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-5', // business_name
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '87',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-6', // commission_monthly_net
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '88',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-7', // contact_person_direct_mobile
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
        'field_id' => '12-8', // depreciation
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '90',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-9', // employer_name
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
        'field_id' => '12-10', // employment_contact_person
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '92',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-11', // employment_job_status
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
        'field_id' => '12-12', // employment_on_probation
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '94',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-13', // end_date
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
        'field_id' => '12-14', // gross_annual_income
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '96',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-15', // income_additional_comments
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
        'field_id' => '12-16', // income_period
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '98',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-17', // income_situation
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
        'field_id' => '12-18', // income_verification_method
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '100',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-19', // investment_income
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
        'field_id' => '12-20', // job_title
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '102',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-21', // nature_of_business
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
        'field_id' => '12-22', // net_income
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '104',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-23', // net_monthly_amount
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
        'field_id' => '12-24', // net_standard_pay
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '106',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-25', // no_income_reason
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
        'field_id' => '12-26', // other_benefit_description
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '108',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-27', // overtime_pay_monthly_net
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
        'field_id' => '12-28', // profit_before_tax_annual
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '110',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-29', // reporting_period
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
        'field_id' => '12-30', // revenue
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '112',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-31', // same_industry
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
        'field_id' => '12-32', // self_employed_date_registered_abn
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '114',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-33', // self_employed_date_registered_gst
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
        'field_id' => '12-34', // self_employed_gst_registered
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '116',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-35', // start_date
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
        'field_id' => '12-36', // estimated_term_in_months
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '118',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-37', // estimated_gap_before_in_weeks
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
        'field_id' => '12-38', // work_allowance_net_monthly
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '120',
        'resource' => $resource,
        'field_id' => '12-15', // 'income_additional_comments',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => ['12-19'],
            ],
        ],
    ],
    [
        'id' => '121',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-11', // employment_job_status
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.employment_job_statuses')),
        ],
    ],
    [
        'id' => '122',
        'resource' => $resource,
        'field_id' => '12-8', // 'depreciation',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => ['12-30'],
            ],
        ],
    ],
    [
        'id' => '123',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-12', // employment_on_probation
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.boolean')),
        ],
    ],
    [
        'id' => '124',
        'resource' => $resource,
        'field_id' => '12-14', // 'gross_annual_income',
        'active' => 1,
        'strict' => '0',
        'level' => 'field',
        'validator' => 'RequiredByKinds',
        'data' => [
            'kinds' => [
                'required' => [],
                'optional' => ['12-28'],
            ],
        ],
    ],
    [
        'id' => '125',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-16', // income_period
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.limited_frequencies')),
        ],
    ],
    [
        'id' => '126',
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
        'id' => '127',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-17', // income_situation
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.income_situations')),
        ],
    ],
    [
        'id' => '128',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-18', // income_verification_method
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.income_verification_methods')),
        ],
    ],
    [
        'id' => '129',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-25', // no_income_reason
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.no_income_reasons')),
        ],
    ],
    [
        'id' => '130',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-29', // reporting_period
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.reporting_periods')),
        ],
    ],
    [
        'id' => '131',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-31', // same_industry
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.boolean')),
        ],
    ],
    [
        'id' => '132',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-11', // employment_job_status
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '133',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-12', // employment_on_probation
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '134',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-16', // income_period
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '135',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-17', // income_situation
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '136',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-18', // income_verification_method
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '137',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-25', // no_income_reason
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '138',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-29', // reporting_period
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '139',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-31', // same_industry
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '140',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-13', // end_date
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date_format:Y-m-d',
        ],
    ],
    [
        'id' => '141',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-32', // self_employed_date_registered_abn
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date_format:Y-m-d',
        ],
    ],
    [
        'id' => '142',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-33', // self_employed_date_registered_gst
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date_format:Y-m-d',
        ],
    ],
    [
        'id' => '143',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-35', // start_date
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'date_format:Y-m-d',
        ],
    ],
    [
        'id' => '144',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-39', // situation_casual_under_20_hours
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '145',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-39', // situation_casual_under_20_hours
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'sometimes',
        ],
    ],
    [
        'id' => '146',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-39', // situation_casual_under_20_hours
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.boolean')),
        ],
    ],
    [
        'id' => '147',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-40', // lender_plenti_industry
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '148',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-40', // lender_plenti_industry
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
        'field_id' => '12-40',
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.lenders.plenti.industry')),
        ],
    ],
    [
        'id' => '150',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-41', // lender_plenti_occupation
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '151',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-41', // lender_plenti_occupation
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
        'field_id' => '12-41',
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.lenders.plenti.occupation')),
        ],
    ],
    [
        'id' => '153',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-42', // lender_now_finance_partner_employed
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '154',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-43', // lender_society_one_occupation
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '155',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-43', // lender_society_one_occupation
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '156',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-43', // lender_society_one_occupation
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:'.implode(',', config('values.lenders.society_one.occupation')),
        ],
    ],
    [
        'id' => '157',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-44', // lender_pepper_industry
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '158',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-44', // lender_pepper_industry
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
        'field_id' => '12-45', // lender_pepper_occupation
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '160',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-45', // lender_pepper_occupation
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '161',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-46', // lender_wisr_occupation
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '162',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-46', // lender_wisr_occupation
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '163',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-47', // lender_wisr_industry
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'string',
        ],
    ],
    [
        'id' => '164',
        'resource' => "{$resource}",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-47', // lender_wisr_industry
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '165',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '12-1', // abn
        'validator' => 'Rule',
        'data' => [
            'rule' => [Abn::class],
        ],
    ],
];
