<?php

$resource = 'addresses';

return array(
    [
        "id" => "",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "", // employment_job_status
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', [
                'Full-Time',
                'Part-Time',
                'Casual',
                'Contract',
                'Self-Employed - Sole-Trader',
                'Self-Employed - Company',
                'Self-Employed - Other',
                'Not Gainfully Employed',
                'Other Income',
            ])
        ]
    ],
    [
        "id" => "",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "", // employment_on_probation
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', ['Yes', 'No'])
        ]
    ],
    [
        "id" => "",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "", // income_period
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', [
                'Weekly',
                'Fortnightly',
                'Monthly',
                'Annual',
            ])
        ]
    ],
    [
        "id" => "",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "", // income_situation
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', [
                'Current Income',
                'Secondary Income',
                'Previous Income',
            ])
        ]
    ],
    [
        "id" => "",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "", // income_verification_method
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', [
                'Full Documentation',
                'No Documentation',
                'Self Declaration',
            ])
        ]
    ],
    [
        "id" => "",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "", // no_income_reason
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', [
                'Student',
                'Travel',
                'Illness',
                'Prison',
            ])
        ]
    ],
    [
        "id" => "",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "", // reporting_period
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', [
                'Previous FY',
                'Current FY YTD',
                'Projected',
            ])
        ]
    ],
    [
        "id" => "",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "", // same_industry
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', ['Yes', 'No'])
        ]
    ],
);
