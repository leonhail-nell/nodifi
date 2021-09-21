<?php

$resource = 'user-settings';

return array(
    [

        'id' => '1',
        'resource' => $resource,
        'active' => 1,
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
        'active' => 1,
        'strict' => 1,
        'level' => 'record',
        'validator' => 'UserSettingStrictRules',
        'data' => [
            'validation' => 'b2cUserShouldNotHaveOrgAndOrgs',
        ],
    ]
);