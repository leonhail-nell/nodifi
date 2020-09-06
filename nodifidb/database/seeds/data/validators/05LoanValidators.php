<?php

/**
 * ! NOTE: If a column/field name is updated,
 * ! CHANGE THE FIELD's VALUE HERE. or
 * ! we parse this file in the artisan command and update it there.
 */

$resource = 'loans';

return array(
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'commercial_child_parts_reference_business_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["143", "144", "145", "147"]],
            "related" => [
                "relationship" => "childParts",
                "min" => 1,
                "max" => null,
                "kinds" => ["219"]
            ]
        ]
    ]
);