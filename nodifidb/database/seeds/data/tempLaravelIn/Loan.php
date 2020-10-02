<?php

$resource = 'loans';

return array(
    [
        "id" => "",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "lead_purpose",
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', [
                'Car Loan',
                'Bike Loan',
                'Agricultural Machinery Loan',
                'Boat Loan',
                'Business Funding',
                'Caravan Loan',
                'Equipment Loan',
                'Heavy Vehicle Loan',
                'Other Loan',
                'Personal Loan',
                'Property Loan',
                'Yellow Goods Loan',
                'Superannuation',
                'Self-Managed Super',
                'Risk Insurance',
                'Share Trading',
                'WorkCover',
                'Age Care',
                'Retirement Planning',
                'Investment Strategies',
                'Company Establishment/Structuring',
                'Social Security (Centrelink)',
                'Other',
                'Manual Clone',
            ])
        ]
    ],
    [
        "id" => "",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "requested_payment_frequency",
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', [
                'Monthly',
                'Fortnightly',
                'Weekly',
                'Annual',
            ])
        ]
    ],
    [
        "id" => "",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "sale_type",
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', [
                'Dealer',
                'Private Sale',
                'Refinance',
                'Sale & Buyback',
                'Pre-Approval',
                'Purchase',
                'Top up',
                'Variation',
            ])
        ]
    ],
);