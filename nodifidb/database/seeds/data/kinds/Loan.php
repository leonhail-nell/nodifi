<?php

return array(

    'resource' => 'loans',

    // Head
    ['id' => '1', 'active' => 1, 	'name' => '' /* will be added in the seeder */],
    ['id' => '2', 'active' => 1, 	'parent_kind_id' => '1', 'name' => 'Company'],
    ['id' => '3', 'active' => 1, 	'parent_kind_id' => '1', 'name' => 'Partnership'],
    ['id' => '4', 'active' => 1, 	'parent_kind_id' => '1', 'name' => 'Trust'],
    ['id' => '5', 'active' => 1, 	'parent_kind_id' => '1', 'name' => 'Individual'],
    ['id' => '6', 'active' => 1, 	'parent_kind_id' => '1', 'name' => 'Sole Trader'],
);