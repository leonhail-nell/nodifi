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
                "resource" => "parts",
                "relationship" => "child",
                "min" => 1,
                "max" => null,
                "kinds" => ["219"]
            ]
        ]
    ],
    
    [
        'field_id' => 1,
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'name' => 'lead_purpose_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => ["143", "144", "145", "146", "147"] 
        ]
    ],
    
    [
        'field_id' => 2,
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'name' => 'lead_loan_amount_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => ["143", "144", "145", "146", "147"]
        ] 
    ],
    
    [
        'field_id' => 3,
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'name' => 'client_ideal_repayment_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => ["143", "144", "145", "146", "147"]
        ]
    ],
    
    [
        'field_id' => 4,
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'name' => 'requested_repayment_frequency_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => ["143", "144", "145", "146", "147"]
            ]
    ],
    
    [
        'field_id' => 17,
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'name' => 'submission_comments_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => ["143", "144", "145", "146", "147"]
        ]
    ],
    
    [
        'field_id' => 18,
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'name' => 'sale_type_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => ["143", "144", "145", "146", "147"]
        ]
    ],
    
    [
        'field_id' => 19,
        'resource' => $resource,
        'strict' => '0',
        'level' => 'field',
        'name' => 'sum_purchase_price_required',
        'value' => 'required',
        'validator' => 'RequiredByKinds',
        'data' => [
            "kinds" => ["143", "144", "145", "146", "147"]
        ]
    ]
);