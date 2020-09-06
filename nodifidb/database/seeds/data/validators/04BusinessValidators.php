<?php

/**
 * ! NOTE: If a column/field name is updated,
 * ! CHANGE THE FIELD's VALUE HERE. or
 * ! we parse this file in the artisan command and update it there.
 */

$resource = 'businesses';

return array(
    [
        'resource' => $resource,
        'strict' => '0',
        'level' => 'record',
        'value' => 'validator',
        'name' => 'partnership_child_parts_partner_required',
        'validator' => 'RelatedKindsRequiredByKinds',
        'data' => [
            "validatable" => ["kinds" => ["52"]],
            "related" => [
                "relationship" => "childParts",
                "min" => 1,
                "max" => null,
                "kinds" => ["216"]
            ]
        ]
    ]
);