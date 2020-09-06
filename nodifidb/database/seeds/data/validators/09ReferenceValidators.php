<?php

$resource = "references";

return array(
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'accountant_business_landlord_personal_address_required',
        'validator' => 'RelatedRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["151","152","153","154"]],
            "related" => [
                "relationship" => "address",
                "min" => 1,
                "max" => 1
            ]
        ]
    ],

    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'accountant_personal_person_required',
        'validator' => 'RelatedRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["151","154"]],
            "related" => [
                "relationship" => "person",
                "min" => 1,
                "max" => 1
            ]
        ]
    ]
);