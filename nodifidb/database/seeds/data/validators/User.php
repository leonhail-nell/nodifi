<?php

use App\Http\Helpers\JsonApi\Resources;

$resource = 'users';

return array(
    [
        'id' => '1',
        'resource' => $resource,
        'active' => 1,
        'strict' => 1,
        'level' => 'field',
        'field_id' => '16-2', // username
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '2',
        'resource' => $resource,
        'active' => 1,
        'strict' => 1,
        'level' => 'field',
        'field_id' => '16-2', // username
        'validator' => 'UserStrictRules',
        'data' => [
            'validation' => 'uniqueUsername',
        ],
    ],
    [
        'id' => '3',
        'resource' => $resource,
        'active' => 1,
        'strict' => 1,
        'level' => 'field',
        'field_id' => '16-3', // email
        'validator' => 'Laravel',
        'data' => [
            'rule' => 'required',
        ],
    ],
    [
        'id' => '4',
        'resource' => $resource,
        'active' => 1,
        'strict' => 1,
        'level' => 'field',
        'field_id' => '16-3', // email
        'validator' => 'UserStrictRules',
        'data' => [
            'validation' => 'uniqueActiveEmail',
        ],
    ],
    [
        'id' => '5',
        'resource' => $resource,
        'active' => 1,
        'strict' => 1,
        'level' => 'field',
        'field_id' => '16-5', // password
        'validator' => 'UserStrictRules',
        'data' => [
            'validation' => 'passwordIsRequired',
        ],
    ],
    [
        'id' => '6',
        'resource' => $resource,
        'active' => 0, // ! No longer applies as of FLEX1-6441
        'strict' => 1,
        'level' => 'record',
        'validator' => 'UserStrictRules',
        'data' => [
            'validation' => 'orgIsRequiredIfB2B',
        ],
    ],
    [
        'id' => '7',
        'resource' => $resource,
        'active' => 0, // ! No longer applies as of FLEX1-6441
        'strict' => 1,
        'level' => 'record',
        'validator' => 'UserStrictRules',
        'data' => [
            'validation' => 'validateGroupAndOrgRelationship',
        ],
    ],
    [
        'id' => '8',
        'resource' => $resource,
        'active' => 0, // ! No longer applies as of FLEX1-6441
        'strict' => 1,
        'level' => 'record',
        'validator' => 'UserStrictRules',
        'data' => [
            'validation' => 'validateGroupsToOrgGroups',
        ],
    ],
    [
        'id' => '9',
        'resource' => $resource,
        'active' => 0, // ! No longer applies as of FLEX1-6441
        'strict' => 1,
        'level' => 'record',
        'validator' => 'UserStrictRules',
        'data' => [
            'validation' => 'cannotUpdateWithActiveGroup',
        ],
    ],
);