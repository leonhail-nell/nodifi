<?php

return array(

    'resource' => 'incomes',

    // Head
    ['id' => '1', 'name' => '' /* will be added in the seeder */],

    // Centrelink family
    ['id' => '2',  'parent_kind_id' => '1', 'name' => 'Centrelink'],
    ['id' => '3',  'parent_kind_id' => '2', 'name' => 'Age Pension'],
    ['id' => '4',  'parent_kind_id' => '2', 'name' => 'Carer Allowance'],
    ['id' => '5',  'parent_kind_id' => '2', 'name' => 'Child Care Benefit'],
    ['id' => '6',  'parent_kind_id' => '2', 'name' => 'Defence Service Pension'],
    ['id' => '7',  'parent_kind_id' => '2', 'name' => 'Disability Support Pension'],
    ['id' => '8',  'parent_kind_id' => '2', 'name' => 'Family Allowance'],
    ['id' => '9',  'parent_kind_id' => '2', 'name' => 'Family Tax Benefit'],
    ['id' => '10', 'parent_kind_id' => '2', 'name' => 'Newstart'],
    ['id' => '11', 'parent_kind_id' => '2', 'name' => 'Other Benefits'],
    ['id' => '12', 'parent_kind_id' => '2', 'name' => 'Parenting Payments'],
    ['id' => '13', 'parent_kind_id' => '2', 'name' => 'Widows Allowance'],
    ['id' => '14', 'parent_kind_id' => '2', 'name' => 'Youth Allowance'],

    ['id' => '15',  'parent_kind_id' => '1', 'name' => 'Child Support'],
    ['id' => '16',  'parent_kind_id' => '1', 'name' => 'Company Director'],

    // Investment Income family
    ['id' => '17',  'parent_kind_id' => '1',  'name' => 'Investment Income'],
    ['id' => '18',  'parent_kind_id' => '17', 'name' => 'Dividends'],
    ['id' => '19',  'parent_kind_id' => '17', 'name' => 'Other Investment'],
    ['id' => '20',  'parent_kind_id' => '17', 'name' => 'Private Pension'],
    ['id' => '21',  'parent_kind_id' => '17', 'name' => 'Rental Income'],
    ['id' => '22',  'parent_kind_id' => '17', 'name' => 'Superannuation'],

    ['id' => '23',  'parent_kind_id' => '1', 'name' => 'No Income'],

    // Other Income Family
    ['id' => '24',  'parent_kind_id' => '1',  'name' => 'No Income'],
    ['id' => '25',  'parent_kind_id' => '24', 'name' => 'Income Protection Payment'],
    ['id' => '26',  'parent_kind_id' => '24', 'name' => 'Other Income'],
    ['id' => '27',  'parent_kind_id' => '24', 'name' => 'Workers Compensation'],

    ['id' => '28',  'parent_kind_id' => '1',  'name' => 'PAYG Employment'],
    ['id' => '29',  'parent_kind_id' => '1',  'name' => 'Self-Employed'],
    ['id' => '30',  'parent_kind_id' => '1',  'name' => 'Business Income'],
);