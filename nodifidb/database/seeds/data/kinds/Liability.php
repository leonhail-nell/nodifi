<?php

return array(

    'resource' => 'liabilities',

    // Head
    ['id' => '1', 'name' => '' /* will be added in the seeder */],

    // Cards & Credit family
    ['id' => '2',  'parent_kind_id' => '1', 'name' => 'Cards & Credit'],
    ['id' => '3',  'parent_kind_id' => '2', 'name' => 'Credit Card'],
    ['id' => '4',  'parent_kind_id' => '2', 'name' => 'Fuel Card'],
    ['id' => '5',  'parent_kind_id' => '2', 'name' => 'Line of Credit - Unsecured'],
    ['id' => '6',  'parent_kind_id' => '2', 'name' => 'Overdraft'],
    ['id' => '7',  'parent_kind_id' => '2', 'name' => 'Store Card'],

    // Loan - Asset family
    ['id' => '8',   'parent_kind_id' => '1', 'name' => 'Loan - Asset'],
    ['id' => '9',   'parent_kind_id' => '8', 'name' => 'Car Loan'],
    ['id' => '10',  'parent_kind_id' => '8', 'name' => 'Novated Lease'],
    ['id' => '11',  'parent_kind_id' => '8', 'name' => 'Other Asset Loan'],

    // Loan - Other family
    ['id' => '12', 'parent_kind_id' => '1',  'name' => 'Loan - Other'],
    ['id' => '13', 'parent_kind_id' => '12', 'name' => 'Interest-Free (non-card)'],
    ['id' => '14', 'parent_kind_id' => '12', 'name' => 'Loan as Guarantor'],
    ['id' => '15', 'parent_kind_id' => '12', 'name' => 'Other Loan'],
    ['id' => '16', 'parent_kind_id' => '12', 'name' => 'Pay-Day Loan'],
    ['id' => '17', 'parent_kind_id' => '12', 'name' => 'Unsecured Personal Loan'],

    // Loan - Real Estate family
    ['id' => '18', 'parent_kind_id' => '1',  'name' => 'Loan - Real Estate'],
    ['id' => '19', 'parent_kind_id' => '18', 'name' => 'Line of Credit - Secured'],
    ['id' => '20', 'parent_kind_id' => '18', 'name' => 'Mortgage - Investment'],
    ['id' => '21', 'parent_kind_id' => '18', 'name' => 'Mortgage - Owner Occupied'],

    // Other Liability family
    ['id' => '22', 'parent_kind_id' => '1',  'name' => 'Other Liability'],
    ['id' => '23', 'parent_kind_id' => '22', 'name' => 'HECS-HELP'],
    ['id' => '24', 'parent_kind_id' => '22', 'name' => 'Other Liability'],
    ['id' => '25', 'parent_kind_id' => '22', 'name' => 'Outstanding Taxation'],
);