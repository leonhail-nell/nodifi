<?php

$resource = 'addresses';

return array(
    [
        "id" => "",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "", // expense_group
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', [
                "Property Investment",
                "Car & Asset Finance",
                "Other Loans",
                "Other Expense",
            ])
        ]
    ],
    [
        "id" => "",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "", // payment_frequency
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', [
                'Daily',
                'Weekly',
                'Fortnightly',
                'Monthly',
                'Quarterly',
                'Half-Yearly',
                'Annual',
            ])
        ]
    ],
    [
        "id" => "",
        "resource" => $resource,
        "strict" => "1",
        "level" => "field",
        "field_id" => "", // financial_institution
        "validator" => "Laravel",
        "data" => [
            "rule" => "in:" . implode(',', [
                'AdelaideBank',
                'Afterpay',
                'AMP',
                'AMS',
                'ANZ',
                'AXA',
                'Bank Of Melbourne',
                'Bank Of Queensland',
                'Bank Of South Australia',
                'BankWest',
                'Bluestone',
                'Cash Converters',
                'CBA',
                'Challenge Bank',
                'Citibank',
                'Finance 1',
                'Heritage',
                'Homeloans Ltd',
                'Homeside',
                'HSBC',
                'ING',
                'Latitude',
                'Liberty',
                'Macquarie',
                'Money 3',
                'NAB',
                'Non-bank Lender',
                'Other',
                'Pepper',
                'Private Source',
                'RAMS',
                'Resimac',
                'St. George',
                'Suncorp Metway',
                'The Rock',
                'Westpac',
            ])
        ]
    ],
);
