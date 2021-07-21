<?php

$resource = 'user-settings';

return array(
    [
        'id' => '1',
        'resource' => $resource,
        'active' => 1,
        'strict' => 1,
        'level' => 'field',
        'field_id' => '42-2', // b2b
        'validator' => 'UserSettingStrictRules',
        'data' => [
            'validation' => 'userMustHaveOrgIfB2B',
        ],
    ],
);