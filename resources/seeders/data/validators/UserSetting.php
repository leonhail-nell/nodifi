<?php

$resource = 'user-settings';

return [
    [

        'id' => '1',
        'resource' => $resource,
        'active' => 0, // ! No longer applies as of FLEX1-6441
        'strict' => 1,
        'level' => 'record',
        'validator' => 'UserSettingStrictRules',
        'data' => [
            'validation' => 'b2bUserMustHaveOrg',
        ],
    ],
    [
        'id' => '2',
        'resource' => $resource,
        'active' => 0, // ! No longer applies as of FLEX1-6441
        'strict' => 1,
        'level' => 'record',
        'validator' => 'UserSettingStrictRules',
        'data' => [
            'validation' => 'b2cUserShouldNotHaveOrgAndGroups',
        ],
    ],
    [
        'id' => '3',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '42-3',
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '4',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '42-3',
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '5',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '42-4',
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'numeric',
        ],
    ],
    [
        'id' => '6',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '42-4',
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '7',
        'resource' => "$resource",
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '42-3',
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required_if:locked-rate,1',
        ],
    ],
    [
        'id' => '8',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '42-5', // can_submit_app_own
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],
    ],
    [
        'id' => '9',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '42-6', // can_submit_app_others
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],
    ],
    [
        'id' => '10',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '42-7', // can_select_app_owner_own
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],
    ],
    [
        'id' => '11',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '42-8', // can_select_app_owner_others
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],
    ],
    [
        'id' => '12',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '42-9', // attach_to_users_on_applications_created
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],
    ],
    [
        'id' => '13',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '42-10', // attach_to_users_on_applications_updated
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],

    ],
    [
        'id' => '14',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '42-11', // assister
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],
    ],
    [
        'id' => '15',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '42-11', // assister
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '16',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '42-12', // can_select_application
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],

    ],
    [
        'id' => '17',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '42-13', // can_select_quote
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],

    ],
    [
        'id' => '18',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '42-14', // can_select_tnf
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],

    ],
    [
        'id' => '19',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '42-15', // can_select_scenario
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],

    ],
    [
        'id' => '20',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '42-16', // can_select_app_consumer_asset
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],

    ],
    [
        'id' => '21',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '42-17', // can_select_app_consumer_personal
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],

    ],
    [
        'id' => '22',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '42-18', // can_select_app_commercial_asset
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],

    ],
    [
        'id' => '23',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '42-19', // can_select_app_commercial_funding
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],

    ],
    [
        'id' => '24',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '42-20', // can_select_integrations
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'integer',
        ],

    ],
    [
        'id' => '25',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '42-20', // can_select_integrations
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'in:1,0',
        ],

    ],
    [
        'id' => '26',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '42-20', // can_select_integrations
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '27',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '42-22', // restrict_to_lightning_lenders
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'nullable',
        ],
    ],
    [
        'id' => '28',
        'resource' => $resource,
        'active' => 1,
        'strict' => '1',
        'level' => 'field',
        'field_id' => '42-22', // restrict_to_lightning_lenders
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'array',
        ],
    ],
];
