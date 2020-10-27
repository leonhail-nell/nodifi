<?php

return array(

    'resource' => 'incomes',

    // Head
    ['id' => '1', 	'active' => 1, 	'name' => '' /* will be added in the seeder */],
    ['id' => '2',  	'active' => 1, 	'parent_kind_id' => '1', 	'name' => 'Centrelink'],
    ['id' => '3',  	'active' => 1, 	'parent_kind_id' => '2', 	'name' => 'Age Pension'],
    ['id' => '4',  	'active' => 1, 	'parent_kind_id' => '2', 	'name' => 'Carer Allowance'],
    ['id' => '5',  	'active' => 1, 	'parent_kind_id' => '2', 	'name' => 'Child Care Benefit'],
    ['id' => '6',  	'active' => 1, 	'parent_kind_id' => '2', 	'name' => 'Defence Service Pension'],
    ['id' => '7',  	'active' => 1, 	'parent_kind_id' => '2', 	'name' => 'Disability Support Pension'],
    ['id' => '8',  	'active' => 1, 	'parent_kind_id' => '2', 	'name' => 'Family Allowance'],
    ['id' => '9',  	'active' => 1, 	'parent_kind_id' => '2', 	'name' => 'Family Tax Benefit'],
    ['id' => '10', 	'active' => 1, 	'parent_kind_id' => '2', 	'name' => 'Newstart'],
    ['id' => '11', 	'active' => 1, 	'parent_kind_id' => '2', 	'name' => 'Other Benefits'],
    ['id' => '12', 	'active' => 1, 	'parent_kind_id' => '2', 	'name' => 'Parenting Payments'],
    ['id' => '13', 	'active' => 1, 	'parent_kind_id' => '2', 	'name' => 'Widows Allowance'],
    ['id' => '14', 	'active' => 1, 	'parent_kind_id' => '2', 	'name' => 'Youth Allowance'],
    ['id' => '15',  'active' => 1, 	'parent_kind_id' => '1', 	'name' => 'Child Support'],
    ['id' => '16',  'active' => 1, 	'parent_kind_id' => '1', 	'name' => 'Company Director'],
    ['id' => '17',  'active' => 1, 	'parent_kind_id' => '1',  	'name' => 'Investment Income'],
    ['id' => '18',  'active' => 1, 	'parent_kind_id' => '17', 	'name' => 'Dividends'],
    ['id' => '19',  'active' => 1, 	'parent_kind_id' => '17', 	'name' => 'Other Investment'],
    ['id' => '20',  'active' => 1, 	'parent_kind_id' => '17', 	'name' => 'Private Pension'],
    ['id' => '21',  'active' => 1, 	'parent_kind_id' => '17', 	'name' => 'Rental Income'],
    ['id' => '22',  'active' => 1, 	'parent_kind_id' => '17', 	'name' => 'Superannuation'],
    ['id' => '23',  'active' => 1, 	'parent_kind_id' => '1', 	'name' => 'No Income'],
    ['id' => '24',  'active' => 1, 	'parent_kind_id' => '1',  	'name' => 'Other Income'],
    ['id' => '25',  'active' => 1, 	'parent_kind_id' => '24', 	'name' => 'Income Protection Payment'],
    ['id' => '26',  'active' => 1, 	'parent_kind_id' => '24', 	'name' => 'Other Income'],
    ['id' => '27',  'active' => 1, 	'parent_kind_id' => '24', 	'name' => 'Workers Compensation'],
    ['id' => '28',  'active' => 1, 	'parent_kind_id' => '1',  	'name' => 'PAYG Employment'],
    ['id' => '29',  'active' => 1, 	'parent_kind_id' => '1',  	'name' => 'Self-Employed'],
    ['id' => '30',  'active' => 1, 	'parent_kind_id' => '1',  	'name' => 'Business Income'],
);