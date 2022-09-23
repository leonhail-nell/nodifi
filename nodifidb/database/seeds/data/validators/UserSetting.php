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
];
