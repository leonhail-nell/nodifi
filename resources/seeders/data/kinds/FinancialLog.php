<?php

return [

    'resource' => 'financial-logs',

    // Head
    ['id' => '1', 'active' => 1, 	'name' => '' /* will be added in the seeder */],
    ['id' => '2', 'active' => 1, 	'parent_kind_id' => '1', 'name' => 'Origination Fee'],
    ['id' => '3', 'active' => 1, 	'parent_kind_id' => '1', 'name' => 'Brokerage'],
    ['id' => '4', 'active' => 1, 	'parent_kind_id' => '1', 'name' => 'Aggregator Commission'],
    ['id' => '5', 'active' => 1, 	'parent_kind_id' => '1', 'name' => 'Redraw'],
    ['id' => '6', 'active' => 1, 	'parent_kind_id' => '1', 'name' => 'Trail'],
    ['id' => '7', 'active' => 1, 	'parent_kind_id' => '1', 'name' => 'Insurance'],
    ['id' => '8', 'active' => 1, 	'parent_kind_id' => '1', 'name' => 'Referral Fee'],
    ['id' => '9', 'active' => 1, 	'parent_kind_id' => '1', 'name' => 'Clawback'],
    ['id' => '10', 'active' => 1, 	'parent_kind_id' => '1', 'name' => 'Lender Rebate'],
];
