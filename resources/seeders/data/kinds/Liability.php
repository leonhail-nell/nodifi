<?php

return [

    'resource' => 'liabilities',

    // Head
    ['id' => '1', 	'active' => 1, 	'name' => '' /* will be added in the seeder */],
    ['id' => '2',  	'active' => 1, 	'parent_kind_id' => '1', 	'name' => 'Cards & Credit'],
    ['id' => '3',  	'active' => 1, 	'parent_kind_id' => '2', 	'name' => 'Credit Card'],
    ['id' => '4',  	'active' => 1, 	'parent_kind_id' => '2', 	'name' => 'Fuel Card'],
    ['id' => '5',  	'active' => 1, 	'parent_kind_id' => '2', 	'name' => 'Line of Credit - Unsecured'],
    ['id' => '6',  	'active' => 1, 	'parent_kind_id' => '2', 	'name' => 'Overdraft'],
    ['id' => '7',  	'active' => 1, 	'parent_kind_id' => '2', 	'name' => 'Store Card'],
    ['id' => '8',   'active' => 1, 	'parent_kind_id' => '1', 	'name' => 'Loan - Asset'],
    ['id' => '9',   'active' => 1, 	'parent_kind_id' => '8', 	'name' => 'Car Loan'],
    ['id' => '10',  'active' => 1, 	'parent_kind_id' => '8', 	'name' => 'Novated Lease'],
    ['id' => '11',  'active' => 1, 	'parent_kind_id' => '8', 	'name' => 'Other Asset Loan'],
    ['id' => '12', 	'active' => 1, 	'parent_kind_id' => '1',  	'name' => 'Loan - Other'],
    ['id' => '13', 	'active' => 1, 	'parent_kind_id' => '12', 	'name' => 'Interest-Free (non-card)'],
    ['id' => '14', 	'active' => 1, 	'parent_kind_id' => '12', 	'name' => 'Loan as Guarantor'],
    ['id' => '15', 	'active' => 1, 	'parent_kind_id' => '12', 	'name' => 'Other Loan'],
    ['id' => '16', 	'active' => 1, 	'parent_kind_id' => '12', 	'name' => 'Pay-Day Loan'],
    ['id' => '17', 	'active' => 1, 	'parent_kind_id' => '12', 	'name' => 'Unsecured Personal Loan'],
    ['id' => '18', 	'active' => 1, 	'parent_kind_id' => '1',  	'name' => 'Loan - Real Estate'],
    ['id' => '19', 	'active' => 1, 	'parent_kind_id' => '18', 	'name' => 'Line of Credit - Secured'],
    ['id' => '20', 	'active' => 1, 	'parent_kind_id' => '18', 	'name' => 'Mortgage - Investment'],
    ['id' => '21', 	'active' => 1, 	'parent_kind_id' => '18', 	'name' => 'Mortgage - Owner Occupied'],
    ['id' => '22', 	'active' => 1, 	'parent_kind_id' => '1',  	'name' => 'Other Liability'],
    ['id' => '23', 	'active' => 1, 	'parent_kind_id' => '22', 	'name' => 'HECS-HELP'],
    ['id' => '24', 	'active' => 1, 	'parent_kind_id' => '22', 	'name' => 'Other Liability'],
    ['id' => '25', 	'active' => 1, 	'parent_kind_id' => '22', 	'name' => 'Outstanding Taxation'],
    ['id' => '26', 	'active' => 1, 	'parent_kind_id' => '22', 	'name' => 'Buy Now Pay Later'],
];
