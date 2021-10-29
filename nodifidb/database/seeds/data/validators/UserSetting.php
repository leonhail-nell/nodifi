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
    ],
    [
        "id" => "3",
        "resource" => "$resource",
        "active" => 1,
        "strict" => "1",
        "level" => "field",
        "field_id" => "42-3",
        "validator" => "Laravel",
        "data" => [
            "rule" => "numeric"
        ],
    ],
    [
        "id" => "4",
        "resource" => "$resource",
        "active" => 1,
        "strict" => "1",
        "level" => "field",
        "field_id" => "42-3",
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ],
    ],
    [
        "id" => "5",
        "resource" => "$resource",
        "active" => 1,
        "strict" => "1",
        "level" => "field",
        "field_id" => "42-4",
        "validator" => "Laravel",
        "data" => [
            "rule" => "numeric"
        ],
    ],
    [
        "id" => "6",
        "resource" => "$resource",
        "active" => 1,
        "strict" => "1",
        "level" => "field",
        "field_id" => "42-4",
        "validator" => "Laravel",
        "data" => [
            "rule" => "nullable"
        ],
    ],
    [
        "id" => "7",
        "resource" => "$resource",
        "active" => 1,
        "strict" => "1",
        "level" => "field",
        "field_id" => "42-3",
        "validator" => "Laravel",
        "data" => [
            "rule" => "required_if:locked-rate,1"
        ],
    ],
);